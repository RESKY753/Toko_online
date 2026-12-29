package pesanancontroller

import (
	"crypto/sha512" // Package bawaan Go untuk menghitung hash SHA-512
	"encoding/hex"  // Package untuk mengubah hasil hash (bytes) menjadi string heksadesimal
	"fmt"           // Package untuk format string (dipakai juga kalau mau log)
	"net/http"      // Package kode status HTTP
	"os"            // Package untuk membaca environment variable dari .env
	"time"          // Package waktu (dipakai di fungsi Create)
	"strings"
	"github.com/RESKY753/Toko_online/helpers" // Helper Midtrans
	"github.com/RESKY753/Toko_online/models"  // Model DB GORM
	"github.com/gin-gonic/gin"                // Framework Gin
	"gorm.io/gorm"                            // Package GORM untuk gorm.Expr dan Transaction
)

func Index(c *gin.Context) {
	// Ambil user_id dari middleware JWT
	UserId := c.GetInt64("user_id")
	if UserId == 0 {
		c.AbortWithStatusJSON(http.StatusUnauthorized, gin.H{"message": "user_id tidak valid"})
		return
	}

	// Ambil nilai ?status=... dari URL (contoh: "belum dibayar", "sedang dikemas", "semua")
	status := c.Query("status")

	var pesanan []models.Pesanan

	// Query dasar: hanya tampilkan pesanan milik user yang sedang login, urutkan dari yang terbaru
	query := models.DB.Where("user_id = ?", UserId).Order("created_at DESC")

	if status != "" && status != "semua" {
		switch status {
		case "belum dibayar":
			// Karena "belum dibayar" tidak ada di enum kolom status, filter ke payment_status = 'pending'
			query = query.Where("payment_status = ?", "pending")
		case "sedang dikemas", "dikirim", "di gudang", "sedang diantar", "pesanan sampai", "pesanan selesai", "pesanan direturn":
			// Untuk tab status pengiriman, hanya tampilkan yang sudah dibayar (opsional, biar pesanan pending nggak ikut masuk ke "sedang dikemas")
			query = query.Where("status = ? AND payment_status = ?", status, "paid")
		default:
			// Jika ada nilai status lain di luar enum, filter langsung ke kolom status
			query = query.Where("status = ?", status)
		}
	}

	if err := query.Preload("Produk").Preload("User").Find(&pesanan).Error; err != nil {
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "gagal mengambil data pesanan"})
		return
	}

	c.JSON(http.StatusOK, gin.H{"pesanan": pesanan})
}

func Create(c *gin.Context) { // Handler Gin untuk endpoint POST /api/pesanans
	// 1. Wadah untuk menampung data JSON yang dikirim dari Laravel.
	// Sengaja TIDAK menerima Harga/Total produk dari client demi keamanan.
	var input struct {
		Items []struct { // Array daftar produk yang di-checkout (bisa 1 atau lebih)
			ProdukId int64 `json:"produk_id" binding:"required"`   // ID produk wajib ada
			Qty      int64 `json:"qty" binding:"required,min=1"`   // Jumlah beli wajib minimal 1
		} `json:"items" binding:"required,min=1"` // Wajib berupa array dan minimal 1 produk
		Alamat       string `json:"alamat" binding:"required"` // Alamat pengiriman wajib diisi
		Ongkir       int64  `json:"ongkir"`                    // Ongkos kirim dari pilihan kurir (0 jika gratis)
		BiayaLayanan int64  `json:"biaya_layanan"`             // Biaya layanan (misal 1000)
	}

	// Validasi input JSON dari request body terhadap struct di atas
	if err := c.ShouldBindJSON(&input); err != nil {
		c.JSON(http.StatusBadRequest, gin.H{"error": err.Error()}) // Jika tidak sesuai, balas 400 Bad Request
		return
	}

	// Ambil user_id dari middleware JWT
	userID := c.GetInt64("user_id")

	// Amankan nilai ongkir & biaya layanan agar tidak bisa dikirim angka negatif via Inspect Element
	if input.Ongkir < 0 {
		input.Ongkir = 0
	}
	if input.BiayaLayanan < 0 {
		input.BiayaLayanan = 0
	}

	// 2. Hitung subtotal semua produk berdasarkan harga ASLI dari database MySQL
	type detailProduk struct { // Struct sementara untuk menyimpan data produk & subtotal tiap baris
		Produk   models.Produk
		Qty      int64
		Subtotal int64
	}

	var daftarDetail []detailProduk // Slice penampung seluruh produk yang valid
	var subtotalSemuaProduk int64   // Penampung total harga seluruh produk sebelum ongkir & biaya layanan

	for _, item := range input.Items { // Loop setiap produk yang dikirim Laravel
		var produk models.Produk // Variabel untuk menampung 1 baris produk dari MySQL
		if err := models.DB.First(&produk, item.ProdukId).Error; err != nil { // Cari produk berdasarkan ID
			c.JSON(http.StatusNotFound, gin.H{"error": fmt.Sprintf("produk dengan ID %d tidak ditemukan", item.ProdukId)})
			return
		}

		// Cek apakah stok produk mencukupi jumlah beli
		if int64(produk.Stok) < item.Qty {
			c.JSON(http.StatusBadRequest, gin.H{"error": fmt.Sprintf("stok %s tidak mencukupi", produk.NamaProduk)})
			return
		}

		subtotalItem := int64(produk.Harga) * item.Qty // Harga asli DB * jumlah beli
		subtotalSemuaProduk += subtotalItem            // Tambahkan ke subtotal gabungan semua produk

		daftarDetail = append(daftarDetail, detailProduk{ // Simpan detail untuk dipakai saat insert ke tabel pesanans
			Produk:   produk,
			Qty:      item.Qty,
			Subtotal: subtotalItem,
		})
	}

	// 3. Total akhir yang dikirim ke Midtrans = seluruh produk + ongkir + biaya layanan
	totalBayar := subtotalSemuaProduk + input.Ongkir + input.BiayaLayanan

	// 4. Buat 1 OrderID unik (format: PK-<timestamp_detik>-<user_id>)
	orderID := fmt.Sprintf("PK-%d-%d", time.Now().Unix(), userID)

	// 5. Panggil helper untuk meminta Snap Token & Redirect URL ke Midtrans Sandbox dengan totalBayar gabungan
	snapToken, redirectURL, err := helpers.RequestMidtransSnap(orderID, totalBayar)
	if err != nil {
		c.JSON(http.StatusBadGateway, gin.H{"error": "gagal menghubungi Midtrans: " + err.Error()})
		return
	}

	err = models.DB.Transaction(func(tx *gorm.DB) error {
	for i, d := range daftarDetail {
		totalPerBaris := d.Subtotal
		if i == 0 {
			// Ongkir & biaya layanan ditambahkan ke baris pertama saja agar tidak terhitung dobel
			totalPerBaris += input.Ongkir + input.BiayaLayanan
		}

		// Jika lebih dari 1 produk, tambahkan akhiran -1, -2 dst agar tidak kena Duplicate Entry
		orderIDBaris := orderID
		if len(daftarDetail) > 1 {
			orderIDBaris = fmt.Sprintf("%s-%d", orderID, i+1)
		}

		pesanan := models.Pesanan{
			UserId:        userID,
			ProdukId:      int64(d.Produk.ID),
			OrderID:       orderIDBaris, // Unik di MySQL (contoh: PK-1798085355-11-1, PK-1798085355-11-2)
			Qty:           d.Qty,
			Total:         totalPerBaris,
			PaymentStatus: "pending",
			Status:        "sedang dikemas",
			SnapToken:     snapToken,   // Token Midtrans tetap sama untuk semua item
			RedirectURL:   redirectURL, // Link bayar Midtrans tetap sama untuk semua item
			Alamat:        input.Alamat,
		}

		if err := tx.Create(&pesanan).Error; err != nil {
			return err
		}
	}
	return nil
})

	if err != nil {
		c.JSON(http.StatusInternalServerError, gin.H{"error": "gagal menyimpan pesanan: " + err.Error()})
		return
	}

	// 7. Kembalikan respons sukses ke Laravel beserta total gabungan & redirect_url Midtrans
	c.JSON(http.StatusCreated, gin.H{
		"message":      "pesanan berhasil dibuat",
		"order_id":     orderID,
		"total":        totalBayar,
		"snap_token":   snapToken,
		"redirect_url": redirectURL,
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

func MidtransWebhook(c *gin.Context) { // Mendefinisikan handler Gin bernama MidtransWebhook untuk menerima notifikasi dari Midtrans
	var notif struct { // Membuat struct sementara untuk menampung payload JSON dari Midtrans
		OrderID           string `json:"order_id"`           // ID pesanan unik (contoh: "PK-1766384200-1")
		StatusCode        string `json:"status_code"`        // Kode status transaksi dari Midtrans (contoh: "200")
		GrossAmount       string `json:"gross_amount"`       // Total nominal transaksi dalam bentuk string (contoh: "50000.00")
		SignatureKey      string `json:"signature_key"`      // Tanda tangan digital SHA-512 kiriman Midtrans
		TransactionStatus string `json:"transaction_status"` // Status transaksi (settlement, capture, pending, expire, dll)
		FraudStatus       string `json:"fraud_status"`       // Status pengecekan anti-fraud (biasanya "accept" untuk kartu kredit)
	} // Penutup definisi struct notif

	if err := c.ShouldBindJSON(&notif); err != nil { // Membaca dan mem-parsing body JSON request ke variabel notif
		c.JSON(http.StatusBadRequest, gin.H{"error": err.Error()}) // Jika format JSON salah, balas HTTP 400 Bad Request
		return                                                     // Hentikan eksekusi fungsi
	} // Penutup if validasi JSON

	// Bersihkan spasi, tab, newline (\r\n), dan tanda kutip (" / ') dari MIDTRANS_SERVER_KEY di file .env
	serverKey := strings.Trim(os.Getenv("MIDTRANS_SERVER_KEY"), "\"' \t\r\n") // Ambil Server Key dari environment variable lalu bersihkan karakter berlebih
	if serverKey == "" { // Cek apakah Server Key ternyata kosong (.env belum di-load atau salah nama variabel)
		c.JSON(http.StatusInternalServerError, gin.H{"error": "MIDTRANS_SERVER_KEY kosong di server"}) // Kirim HTTP 500 agar langsung ketahuan
		return                                                                                        // Hentikan eksekusi fungsi
	} // Penutup if cek serverKey kosong

	// Verifikasi signature resmi Midtrans: SHA512(order_id + status_code + gross_amount + server_key)
	raw := notif.OrderID + notif.StatusCode + notif.GrossAmount + serverKey // Gabungkan 4 string sesuai rumus resmi Midtrans
	hash := sha512.Sum512([]byte(raw))                                      // Enkripsi/hash gabungan string menggunakan algoritma SHA-512
	expectedSignature := hex.EncodeToString(hash[:])                        // Ubah hasil hash biner menjadi teks heksadesimal

	fmt.Println("=== DEBUG WEBHOOK ===")
	fmt.Println("order_id     :", notif.OrderID)
	fmt.Println("status_code  :", notif.StatusCode)
	fmt.Println("gross_amount :", notif.GrossAmount)
	fmt.Println("sig_midtrans :", notif.SignatureKey)
	fmt.Println("sig_server   :", expectedSignature)
	fmt.Println("key_awal     :", serverKey[:min(len(serverKey), 14)])
	fmt.Println("key_buntut :", serverKey[max(0, len(serverKey)-6):])
	fmt.Println("key_panjang  :", len(serverKey))

	// Bandingkan signature dari Midtrans dengan hasil hitungan server (EqualFold = tidak peduli huruf besar/kecil)
	if !strings.EqualFold(strings.TrimSpace(notif.SignatureKey), expectedSignature) { // Jika signature tidak cocok (kemungkinan key beda atau request palsu)
		c.JSON(http.StatusForbidden, gin.H{"error": "signature tidak valid"}) // Tolak request dengan HTTP 403 Forbidden
		return                                                                // Hentikan eksekusi fungsi
	} // Penutup if validasi signature

	// Mapping status transaksi dari Midtrans ke status pembayaran di database kita
	var paymentStatus string // Menyiapkan variabel string untuk menyimpan status pembayaran baru
	switch notif.TransactionStatus { // Cek nilai TransactionStatus yang dikirim Midtrans
	case "capture": // Jika statusnya "capture" (pembayaran kartu kredit)
		if notif.FraudStatus == "accept" { // Pastikan transaksi dinyatakan aman oleh sistem fraud Midtrans
			paymentStatus = "paid" // Ubah status menjadi "paid" (lunas)
		} // Penutup if cek fraud status
	case "settlement": // Jika statusnya "settlement" (transfer bank/VA, QRIS, e-wallet berhasil)
		paymentStatus = "paid" // Ubah status menjadi "paid" (lunas)
	case "pending": // Jika statusnya "pending" (user belum selesai bayar)
		paymentStatus = "pending" // Tetap set "pending"
	case "deny", "expire", "cancel": // Jika pembayaran ditolak, kedaluwarsa, atau dibatalkan
		paymentStatus = "failed" // Ubah status menjadi "failed" (gagal)
	default: // Jika muncul status lain di luar daftar di atas
		paymentStatus = notif.TransactionStatus // Simpan nilai aslinya apa adanya
	} // Penutup blok switch

	if paymentStatus == "" { // Jika tidak ada perubahan status (contoh: capture tapi fraud_status bukan "accept")
		c.JSON(http.StatusOK, gin.H{"message": "webhook diterima tanpa perubahan status"}) // Tetap balas HTTP 200 OK ke Midtrans
		return                                                                             // Hentikan eksekusi fungsi
	} // Penutup if cek paymentStatus kosong

	// Update status pembayaran & kurangi stok secara atomik (kalau salah satu gagal, semua dibatalkan/rollback)
	err := models.DB.Transaction(func(tx *gorm.DB) error { // Memulai database transaction GORM
		var pesanan models.Pesanan // Menyiapkan variabel pesanan untuk menampung data dari tabel pesanans
		if err := tx.Where("order_id = ?", notif.OrderID).First(&pesanan).Error; err != nil { // Cari 1 data pesanan berdasarkan order_id
			return err // Jika tidak ketemu atau error DB, batalkan transaksi (rollback)
		} // Penutup if cari pesanan

		sudahDibayarSebelumnya := pesanan.PaymentStatus == "paid" // Simpan status awal apakah sebelumnya sudah "paid" (mencegah stok terpotong 2x)

		if err := tx.Model(&pesanan).Update("payment_status", paymentStatus).Error; err != nil { // Update kolom payment_status di database
			return err // Jika gagal update, batalkan transaksi (rollback)
		} // Penutup if update payment_status

		if paymentStatus == "paid" && !sudahDibayarSebelumnya { // Kurangi stok HANYA jika status baru "paid" DAN sebelumnya belum "paid"
			if err := tx.Model(&models.Produk{}). // Targetkan tabel produks
				Where("id = ? AND stok >= ?", pesanan.ProdukId, pesanan.Qty). // Pastikan ID produk cocok dan stoknya mencukupi
				Update("stok", gorm.Expr("stok - ?", pesanan.Qty)).Error; err != nil { // Kurangi kolom stok sesuai jumlah beli (pesanan.Qty)
				return err // Jika gagal kurangi stok, batalkan seluruh transaksi (rollback)
			} // Penutup if update stok
		} // Penutup if auto decrement stok

		return nil // Jika semua query sukses, simpan perubahan permanen (commit)
	}) // Penutup blok DB.Transaction

	if err != nil { // Mengecek apakah terjadi error di dalam blok transaksi di atas
		c.JSON(http.StatusInternalServerError, gin.H{"error": "gagal memproses webhook: " + err.Error()}) // Balas HTTP 500 beserta detail error
		return                                                                                            // Hentikan eksekusi fungsi
	} // Penutup if cek error transaksi

	c.JSON(http.StatusOK, gin.H{"message": "webhook diterima, status & stok diperbarui"}) // Wajib balas HTTP 200 OK agar Midtrans tahu webhook berhasil diterima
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
// Struct untuk menangkap data JSON yang dikirim dari Laravel
type UpdateStatusInput struct { // Mendefinisikan struct bernama UpdateStatusInput
	Status string `json:"status" binding:"required"` // Field Status bertipe string, diambil dari JSON key "status", dan wajib diisi
} // Penutup definisi struct UpdateStatusInput

// PUT /pesanans/:order_id/status
func UpdateStatusPesanan(c *gin.Context) { // Membuat fungsi handler Gin untuk mengubah status pesanan
	orderID := c.Param("order_id") // Mengambil nilai :order_id dari parameter URL
	userID, exists := c.Get("user_id") // Mengambil user_id yang sudah disimpan oleh middleware JWT
	if !exists { // Mengecek apakah user_id tidak ditemukan di context (belum login/token bermasalah)
		c.JSON(http.StatusUnauthorized, gin.H{"message": "User tidak terautentikasi"}) // Kirim response error 401 Unauthorized dalam format JSON
		return // Hentikan eksekusi fungsi sampai di sini
	} // Penutup blok if !exists

	var input UpdateStatusInput // Menyiapkan variabel input bertipe struct UpdateStatusInput
	if err := c.ShouldBindJSON(&input); err != nil { // Membaca body JSON ke &input sekaligus mengecek apakah validasinya gagal
		c.JSON(http.StatusBadRequest, gin.H{"message": "Status wajib diisi"}) // Kirim response error 400 Bad Request jika JSON tidak valid/kosong
		return // Hentikan eksekusi fungsi
	} // Penutup blok if validasi JSON

	// Cari pesanan milik user tersebut berdasarkan order_id
	var pesanan models.Pesanan // Menyiapkan variabel pesanan untuk menampung hasil query dari database
	if err := models.DB.Where("order_id = ? AND user_id = ?", orderID, userID).First(&pesanan).Error; err != nil { // Cari 1 data pesanan berdasarkan order_id & user_id
		c.JSON(http.StatusNotFound, gin.H{"message": "Pesanan tidak ditemukan"}) // Kirim error 404 jika data pesanan tidak ditemukan
		return // Hentikan eksekusi fungsi
	} // Penutup blok if query pesanan

	newStatus := strings.ToLower(strings.TrimSpace(input.Status)) // Ubah status baru jadi huruf kecil dan hapus spasi berlebih di awal/akhir

	// Batasi hanya status tertentu yang boleh diubah sendiri oleh user
	if newStatus == "dibatalkan" { // Cek apakah user meminta membatalkan pesanan
		if strings.ToLower(pesanan.PaymentStatus) != "pending" { // Cek apakah status pembayaran saat ini bukan "pending"
			c.JSON(http.StatusBadRequest, gin.H{"message": "Hanya pesanan belum dibayar yang bisa dibatalkan"}) // Tolak pembatalan jika pesanan sudah dibayar/diproses
			return // Hentikan eksekusi fungsi
		} // Penutup blok if cek payment_status pending
		pesanan.Status = "dibatalkan" // Ubah kolom status pesanan menjadi "dibatalkan"
		pesanan.PaymentStatus = "expired" // Ubah payment_status menjadi "expired" (atau "canceled" sesuai database kamu)
	} else if newStatus == "pesanan selesai" { // Selain itu, cek apakah user menekan tombol konfirmasi "pesanan selesai"
		if strings.ToLower(pesanan.Status) != "pesanan sampai" { // Pastikan status pesanan sebelumnya benar-benar sudah "pesanan sampai"
			c.JSON(http.StatusBadRequest, gin.H{"message": "Pesanan belum sampai, belum bisa diselesaikan"}) // Tolak jika paket belum sampai
			return // Hentikan eksekusi fungsi
		} // Penutup blok if cek status pesanan sampai
		pesanan.Status = "pesanan selesai" // Ubah kolom status pesanan menjadi "pesanan selesai"
	} else { // Jika nilai status selain "dibatalkan" dan "pesanan selesai"
		c.JSON(http.StatusBadRequest, gin.H{"message": "Perubahan status tidak diizinkan"}) // Tolak perubahan status yang tidak valid
		return // Hentikan eksekusi fungsi
	} // Penutup blok if-else if-else status

	// Simpan perubahan ke database MySQL
	if err := models.DB.Save(&pesanan).Error; err != nil { // Eksekusi UPDATE data pesanan ke database MySQL
		c.JSON(http.StatusInternalServerError, gin.H{"message": "Gagal memperbarui status pesanan"}) // Kirim error 500 jika gagal simpan ke DB
		return // Hentikan eksekusi fungsi
	} // Penutup blok if save DB

	c.JSON(http.StatusOK, gin.H{ // Kirim response sukses 200 OK dalam format JSON
		"message": "Status pesanan berhasil diperbarui", // Pesan sukses yang bisa ditampilkan di Laravel
		"pesanan": pesanan, // Kirim kembali data pesanan terbaru
	}) // Penutup c.JSON
} // Penutup fungsi UpdateStatusPesanan