package pesanancontroller

import (
	"crypto/sha512" // Package bawaan Go untuk menghitung hash SHA-512
	"encoding/hex"  // Package untuk mengubah hasil hash (bytes) menjadi string heksadesimal
	"fmt"           // Package untuk format string (dipakai juga kalau mau log)
	"net/http"      // Package kode status HTTP
	"os"            // Package untuk membaca environment variable dari .env
	"time"          // Package waktu (dipakai di fungsi Create)

	"github.com/RESKY753/Toko_online/helpers" // Helper Midtrans
	"github.com/RESKY753/Toko_online/models"  // Model DB GORM
	"github.com/gin-gonic/gin"                // Framework Gin
	"gorm.io/gorm"                            // Package GORM untuk gorm.Expr dan Transaction
)

func Index(c *gin.Context) { // Mendefinisikan handler Gin bernama Index
	UserId := c.GetInt64("user_id") 
if UserId == 0 {
    c.AbortWithStatusJSON(http.StatusUnauthorized, gin.H{"message": "user_id tidak valid"})
    return
}// Mengambil user_id dari middleware JWT
	status := c.Query("status")     // Mengambil nilai ?status=... dari URL (contoh: "dikemas", "dikirim", dll)

	var pesanan []models.Pesanan // Menyiapkan slice kosong untuk menampung data pesanan

	query := models.DB.Where("user_id = ?", UserId) // Query dasar: hanya tampilkan pesanan milik user yang login

	if status != "" { // Jika URL membawa parameter ?status=... (bukan tab "Semua")
		query = query.Where("status = ?", status) // Tambahkan filter WHERE status = ? (ganti "status" jika nama kolom di DB beda)
	}

	if err := query.Preload("Produk").Preload("User").Find(&pesanan).Error; err != nil { // Eksekusi query ke database dan cek error
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "gagal mengambil data pesanan"}) // Balas 500 jika error
		return // Hentikan fungsi
	}

	c.JSON(http.StatusOK, gin.H{"pesanan": pesanan}) // Kirim 200 OK berisi data pesanan (terfilter atau semua)
}

func Create(c *gin.Context) {
	// 1. Wadah untuk menampung data yang dikirim dari Laravel.
	// Sengaja TIDAK menerima field Harga/Total dari client demi keamanan
	// (mencegah user mengubah harga via Inspect Element).
	var input struct {
		ProdukId int64  `json:"produk_id" binding:"required"`
		Qty      int64  `json:"qty" binding:"required,min=1"`
		Alamat   string `json:"alamat" binding:"required"`
	}

	// Validasi input JSON dari request body
	if err := c.ShouldBindJSON(&input); err != nil {
		c.JSON(http.StatusBadRequest, gin.H{"error": err.Error()})
		return
	}

	// 2. Ambil user_id dari middleware JWT (sesuaikan nama key dengan yang kamu set di middleware)
	userID := c.GetInt64("user_id")

	// 3. Cari produk di database MySQL untuk mendapatkan harga ASLI dari server
	var produk models.Produk
	if err := models.DB.First(&produk, input.ProdukId).Error; err != nil {
		c.JSON(http.StatusNotFound, gin.H{"error": "produk tidak ditemukan"})
		return
	}

	// 4. Hitung total di server Go.
	// int64(produk.Harga) dipakai agar tipe datanya sama dengan input.Qty (sama-sama int64)
	total := int64(produk.Harga) * input.Qty

	// 5. Buat OrderID unik (format: PK-<timestamp_detik>-<user_id>)
	// Midtrans akan menolak jika ada dua transaksi dengan order_id yang sama
	orderID := fmt.Sprintf("PK-%d-%d", time.Now().Unix(), userID)

	// 6. Panggil helper untuk meminta Snap Token & Redirect URL ke Midtrans Sandbox
	snapToken, redirectURL, err := helpers.RequestMidtransSnap(orderID, total)
	if err != nil {
		c.JSON(http.StatusBadGateway, gin.H{"error": "gagal menghubungi Midtrans: " + err.Error()})
		return
	}

	// 7. Siapkan data pesanan untuk disimpan ke tabel pesanans di MySQL
	pesanan := models.Pesanan{
		UserId:        userID,
		ProdukId:      input.ProdukId,
		OrderID:       orderID,
		Qty:           input.Qty,
		Total:         total,
		PaymentStatus: "pending",        // Awalnya selalu pending karena user belum bayar
		Status:        "sedang dikemas", // Default status pengiriman dari model kamu
		SnapToken:     snapToken,        // Simpan token dari Midtrans
		RedirectURL:   redirectURL,      // Simpan link halaman bayar dari Midtrans
		Alamat:        input.Alamat,
	}

	// Simpan ke database MySQL lewat GORM
	if err := models.DB.Create(&pesanan).Error; err != nil {
		c.JSON(http.StatusInternalServerError, gin.H{"error": "gagal menyimpan pesanan"})
		return
	}

	// 8. Kembalikan respons sukses ke Laravel beserta redirect_url
	// Nanti Laravel tinggal redirect user ke link redirect_url ini
	c.JSON(http.StatusCreated, gin.H{
		"message":      "pesanan berhasil dibuat",
		"order_id":     pesanan.OrderID,
		"total":        pesanan.Total,
		"snap_token":   pesanan.SnapToken,
		"redirect_url": pesanan.RedirectURL,
	})
}

func Update(c *gin.Context){
	var input struct{
		Id uint `json:"id" binding:"required"`
		Status string `json:"status"`
	}

	if err := c.ShouldBindJSON(&input); err != nil {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": err.Error()})
		return
	}

	pesanan := models.Pesanan{
		ID : input.Id,
		Status: input.Status,
	}

	if err := models.DB.Where("id = ?", input.Id).Updates(&pesanan).Error; err != nil {
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message" : err.Error()})
		return
	}

	c.JSON(http.StatusOK, gin.H{"message" : "Status pesanan berhasil diubah"})
}

func MidtransWebhook(c *gin.Context) { // Mendefinisikan handler Gin bernama MidtransWebhook
	var notif struct { // Struct untuk menampung data JSON notifikasi yang dikirim oleh Midtrans
		OrderID           string `json:"order_id"`           // ID pesanan unik (contoh: "PK-1766384200-1")
		StatusCode        string `json:"status_code"`        // Kode status dari Midtrans (contoh: "200")
		GrossAmount       string `json:"gross_amount"`       // Total nominal transaksi dalam bentuk string (contoh: "50000.00")
		SignatureKey      string `json:"signature_key"`      // Tanda tangan digital SHA-512 dari Midtrans
		TransactionStatus string `json:"transaction_status"` // Status transaksi (settlement, capture, pending, expire, dll)
		FraudStatus       string `json:"fraud_status"`       // Status anti-fraud Midtrans (umumnya "accept" untuk kartu kredit)
	} // Penutup struct notif

	if err := c.ShouldBindJSON(&notif); err != nil { // Membaca body JSON ke dalam struct notif
		c.JSON(http.StatusBadRequest, gin.H{"error": err.Error()}) // Jika format JSON salah, balas 400 Bad Request
		return // Hentikan eksekusi fungsi
	} // Penutup if error bind JSON

	serverKey := os.Getenv("MIDTRANS_SERVER_KEY") // Mengambil Server Key rahasia dari file .env
	raw := notif.OrderID + notif.StatusCode + notif.GrossAmount + serverKey // Gabung 4 teks sesuai rumus resmi Midtrans
	hash := sha512.Sum512([]byte(raw)) // Hash teks gabungan menggunakan algoritma SHA-512
	expectedSignature := hex.EncodeToString(hash[:]) // Ubah hasil hash menjadi string heksadesimal

	if notif.SignatureKey != expectedSignature { // Bandingkan signature kiriman Midtrans dengan hitungan server kita
		c.JSON(http.StatusForbidden, gin.H{"error": "signature tidak valid"}) // Jika tidak cocok (request palsu), tolak 403 Forbidden
		return // Hentikan eksekusi fungsi
	} // Penutup if validasi signature

	var paymentStatus string // Variabel penampung status pembayaran versi database kita
	switch notif.TransactionStatus { // Cek nilai TransactionStatus dari Midtrans
	case "capture": // Jika statusnya "capture" (kartu kredit)
		if notif.FraudStatus == "accept" { // Pastikan transaksi dinyatakan aman oleh Midtrans
			paymentStatus = "paid" // Set status menjadi "paid" (lunas)
		} // Penutup if fraud status
	case "settlement": // Jika statusnya "settlement" (pembayaran berhasil: VA, QRIS, e-wallet)
		paymentStatus = "paid" // Set status menjadi "paid" (lunas)
	case "pending": // Jika statusnya "pending" (belum dibayar)
		paymentStatus = "pending" // Tetap set "pending"
	case "deny", "expire", "cancel": // Jika ditolak, kedaluwarsa, atau dibatalkan
		paymentStatus = "failed" // Set status menjadi "failed" (gagal)
	default: // Jika ada status lain di luar daftar di atas
		paymentStatus = notif.TransactionStatus // Simpan apa adanya sesuai status dari Midtrans
	} // Penutup switch

	if paymentStatus == "" { // Jika paymentStatus ternyata kosong (tidak ada perubahan status)
		c.JSON(http.StatusOK, gin.H{"message": "webhook diterima tanpa perubahan status"}) // Balas 200 OK
		return // Hentikan eksekusi fungsi
	} // Penutup if paymentStatus kosong

	err := models.DB.Transaction(func(tx *gorm.DB) error { // Mulai database transaction agar update status & kurangi stok selalu sinkron
		var pesanan models.Pesanan // Menyiapkan variabel untuk menampung data pesanan dari DB
		if err := tx.Where("order_id = ?", notif.OrderID).First(&pesanan).Error; err != nil { // Cari pesanan berdasarkan order_id
			return err // Jika pesanan tidak ditemukan / error DB, batalkan transaksi (rollback)
		} // Penutup if cari pesanan

		sudahDibayarSebelumnya := pesanan.PaymentStatus == "paid" // Cek apakah pesanan ini sebelumnya sudah berstatus "paid" (cegah stok kepotong 2x)

		if err := tx.Model(&pesanan).Update("payment_status", paymentStatus).Error; err != nil { // Update kolom payment_status di tabel pesanans
			return err // Jika gagal update status, batalkan transaksi (rollback)
		} // Penutup if update payment_status

		if paymentStatus == "paid" && !sudahDibayarSebelumnya { // Kurangi stok HANYA jika status baru "paid" dan sebelumnya belum "paid"
			if err := tx.Model(&models.Produk{}). // Targetkan tabel produks
				Where("id = ? AND stok >= ?", pesanan.ProdukId, pesanan.Qty). // Pastikan ID produk cocok dan stok mencukupi
				Update("stok", gorm.Expr("stok - ?", pesanan.Qty)).Error; err != nil { // Kurangi kolom stok sebesar jumlah beli (pesanan.Qty)
				return err // Jika gagal update stok, batalkan seluruh transaksi (rollback)
			} // Penutup if update stok
		} // Penutup if auto decrement stok

		return nil // Jika semua query berhasil, commit transaksi ke MySQL
	}) // Penutup DB.Transaction

	if err != nil { // Cek apakah transaksi di atas mengalami error
		c.JSON(http.StatusInternalServerError, gin.H{"error": "gagal memproses webhook: " + err.Error()}) // Balas 500 Internal Server Error
		return // Hentikan eksekusi fungsi
	} // Penutup if error transaction

	c.JSON(http.StatusOK, gin.H{"message": "webhook diterima, status & stok diperbarui"}) // Wajib balas 200 OK ke Midtrans
} // Penutup fungsi MidtransWebhook

func Show(c *gin.Context) {
	// Ambil user_id dari middleware JWT (wajib agar user lain tidak bisa ngintip / cegah IDOR)
	UserId := c.GetInt64("user_id")
	if UserId == 0 {
		c.AbortWithStatusJSON(http.StatusUnauthorized, gin.H{"message": "unauthorized"})
		return
	}

	// Ambil order_id dari URL: /api/pesanans/:order_id
	orderID := c.Param("order_id")
	var pesanan models.Pesanan

	// Wajib filter BOTH order_id DAN user_id
	if err := models.DB.
		Preload("Produk").
		Preload("User").
		Where("order_id = ? AND user_id = ?", orderID, UserId).
		First(&pesanan).Error; err != nil {
		c.AbortWithStatusJSON(http.StatusNotFound, gin.H{"message": "pesanan tidak ditemukan"})
		return
	}

	c.JSON(http.StatusOK, gin.H{"pesanan": pesanan})
}
func Create1(c *gin.Context){

}