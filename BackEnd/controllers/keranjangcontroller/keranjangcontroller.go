package keranjangcontroller

import (
	"net/http"

	models "github.com/RESKY753/Toko_online/models"
	"github.com/gin-gonic/gin"
	"gorm.io/gorm"
	"errors"
)
func Index(c *gin.Context) {
	var keranjang []models.Keranjang

	//akan diganti kalau sudah tersambung dengan frond end yang nanti oengambilan aidnya diambil dari sesi login
	UserId := c.GetInt64("user_id")
	
	// 2. Masukkan input.UserId (angkanya), bukan struct-nya, dan tambahkan " = ?"
	if err := models.DB.Preload("User").Preload("Produk").Where("user_id = ?", UserId).Find(&keranjang).Error; err != nil {
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "Gagal mengambil data keranjang"})
		return
	}

	c.JSON(http.StatusOK, gin.H{"keranjang": keranjang})
}

func Count(c *gin.Context) {
	UserId := c.GetInt64("user_id")

	// Opsi A: hitung jumlah jenis produk (baris) di keranjang (gaya Shopee)
	var totalItem int64
	if err := models.DB.Model(&models.Keranjang{}).
		Where("user_id = ?", UserId).
		Count(&totalItem).Error; err != nil {
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "Gagal menghitung keranjang"})
		return
	}

	// Opsi B (pakai ini kalau mau total kuantitas semua barang, bukan jumlah baris):
	// var totalQty int64
	// models.DB.Model(&models.Keranjang{}).
	// 	Select("COALESCE(SUM(jumlah), 0)").
	// 	Where("user_id = ?", UserId).
	// 	Scan(&totalQty)

	c.JSON(http.StatusOK, gin.H{
		"total": totalItem,
	})
}

// Fungsi handler HTTP POST untuk menambah produk ke keranjang
func Create(c *gin.Context) {
	// Ambil user_id bertipe int64 dari middleware JWT (jangan dari body request agar aman)
	UserId := c.GetInt64("user_id")

	// Struct sementara untuk menampung dan memvalidasi JSON body yang dikirim Laravel
	var input struct {
		// ProdukId wajib ada; tag json harus sama persis dengan key yang dikirim Laravel
		ProdukId int64 `json:"produk_id" binding:"required"`
		// Jumlah wajib ada dan minimal 1 (mencegah angka 0 atau minus masuk ke database)
		Jumlah int64 `json:"jumlah" binding:"required,min=1"`
	}

	// 1. Baca JSON body ke variabel input; jika gagal/tidak valid, hentikan dengan 400 Bad Request
	if err := c.ShouldBindJSON(&input); err != nil {
		// Kirim pesan error yang sesuai dengan field yang divalidasi
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "produk_id dan jumlah (minimal 1) wajib diisi"})
		// Wajib return supaya kode di bawah tidak tetap jalan dengan nilai 0
		return
	}

	// Siapkan variabel untuk menampung baris keranjang yang mungkin sudah ada di DB
	var keranjang models.Keranjang

	// 2. Cek apakah user ini sudah punya produk yang sama di tabel keranjangs
	err := models.DB.Where("user_id = ? AND produk_id = ?", UserId, input.ProdukId).First(&keranjang).Error

	// Jika err == nil, berarti data ditemukan (produk sudah ada di keranjang user ini)
	if err == nil {
		// Tambahkan jumlah lama dengan jumlah baru dari input (ubah ke int sesuai struct modelmu)
		keranjang.Jumlah += int(input.Jumlah)

		// Simpan perubahan jumlah ke database (UPDATE)
		if err := models.DB.Save(&keranjang).Error; err != nil {
			// Kirim 500 jika proses update ke DB gagal
			c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "Gagal memperbarui jumlah keranjang"})
			// Hentikan eksekusi
			return
		}

		// Muat ulang relasi User & Produk supaya data yang dikembalikan ke JSON lengkap
		models.DB.Preload("User").Preload("Produk").First(&keranjang, keranjang.ID)

		// Kirim balasan sukses 200 beserta data keranjang terbaru
		c.JSON(http.StatusOK, gin.H{
			"message": "Jumlah produk di keranjang berhasil ditambahkan",
			"data":    keranjang,
		})
		// Hentikan fungsi agar tidak lanjut membuat baris baru di bawah
		return
	}

	// Jika error dari pengecekan bukan karena "data tidak ditemukan", berarti ada error DB sungguhan
	if !errors.Is(err, gorm.ErrRecordNotFound) {
		// Kirim 500 dan hentikan proses
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "Gagal mengecek keranjang"})
		// Hentikan eksekusi
		return
	}

	// 3. Kalau belum ada di keranjang, buat struct baru untuk di-INSERT (CreatedAt & UpdatedAt otomatis diisi GORM)
	keranjang = models.Keranjang{
		// Set UserId dari token JWT
		UserId: UserId,
		// Set ProdukId dari input JSON
		ProdukId: input.ProdukId,
		// Set Jumlah dari input JSON (cast ke int sesuai struct models.Keranjang)
		Jumlah: int(input.Jumlah),
	}

	// Simpan baris baru ke database (INSERT)
	if err := models.DB.Create(&keranjang).Error; err != nil {
		// Kirim 500 jika proses insert gagal
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "Gagal menyimpan ke keranjang"})
		// Hentikan eksekusi
		return
	}

	// Muat relasi User & Produk setelah data berhasil dibuat agar tidak kosong di response JSON
	models.DB.Preload("User").Preload("Produk").First(&keranjang, keranjang.ID)

	// Kirim balasan sukses 200 beserta data keranjang yang baru masuk
	c.JSON(http.StatusOK, gin.H{
		"message": "Berhasil masuk keranjang",
		"data":    keranjang,
	})
}

func Update(c *gin.Context) {
	UserId := c.GetInt64("user_id")

	var input struct {
		ProdukId int64 `json:"produk_id" binding:"required"`
		Jumlah   int   `json:"jumlah"` // pakai int agar 0 tetap bisa masuk (jangan binding:"required" kalau mau support 0/hapus)
	}

	if err := c.ShouldBindJSON(&input); err != nil {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "Format input tidak valid"})
		return
	}

	var keranjang models.Keranjang
	// Cek dulu datanya ada atau tidak
	if err := models.DB.Where("user_id = ? AND produk_id = ?", UserId, input.ProdukId).First(&keranjang).Error; err != nil {
		c.AbortWithStatusJSON(http.StatusNotFound, gin.H{"message": "Produk tidak ditemukan di keranjang"})
		return
	}

	// Kalau jumlah <= 0, hapus dari keranjang
	if input.Jumlah <= 0 {
		if err := models.DB.Delete(&keranjang).Error; err != nil {
			c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "Gagal menghapus produk dari keranjang"})
			return
		}
		c.JSON(http.StatusOK, gin.H{"message": "Produk dihapus dari keranjang"})
		return
	}

	// Update jumlah
	if err := models.DB.Model(&keranjang).Update("jumlah", input.Jumlah).Error; err != nil {
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "Gagal merubah jumlah keranjang"})
		return
	}

	// Ambil ulang data beserta relasi User & Produk buat response (opsional)
	models.DB.Preload("User").Preload("Produk").First(&keranjang, keranjang.ID)

	c.JSON(http.StatusOK, gin.H{
		"message": "Berhasil merubah jumlah keranjang",
		"data":    keranjang,
	})
}

func Delete(c *gin.Context) {
	// Ambil user_id asli dari token (hasil AuthMiddleware), BUKAN dari JSON
	userID := c.GetInt64("user_id")

	// Di input sekarang cukup produk_id saja
	var input struct {
		ProdukId int64 `json:"produk_id" binding:"required"`
	}

	if err := c.ShouldBindJSON(&input); err != nil {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "produk_id wajib diisi"})
		return
	}

	var keranjang models.Keranjang
	if err := models.DB.Where("user_id = ? AND produk_id = ?", userID, input.ProdukId).First(&keranjang).Error; err != nil {
		c.AbortWithStatusJSON(http.StatusNotFound, gin.H{"message": "Produk tidak ditemukan di keranjang"})
		return
	}

	if err := models.DB.Delete(&keranjang).Error; err != nil {
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "Tidak dapat menghapus produk"})
		return
	}

	c.JSON(http.StatusOK, gin.H{"message": "Produk berhasil dihapus"})
}