package keranjangcontroller

import (
	"net/http"

	models "github.com/RESKY753/Toko_online/models"
	"github.com/gin-gonic/gin"
	"fmt"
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
	var input struct {
		// ID produk wajib ada (binding:"required")
		ProdukId uint `json:"produk_id" binding:"required"`
		// Jumlah barang wajib ada dan minimal 1 (binding:"required,min=1")
		Jumlah   int  `json:"jumlah" binding:"required,min=1"`
	}

	// Baca JSON dari request body lalu masukkan ke variabel input; jika format salah, tolak
	if err := c.ShouldBindJSON(&input); err != nil {
		// Kirim response HTTP 400 Bad Request dengan pesan error
		c.JSON(http.StatusBadRequest, gin.H{"message": "Input tidak valid"})
		// Hentikan eksekusi fungsi agar tidak lanjut ke proses database
		return
	}

	// Ambil ID user yang sedang login dari context middleware JWT
		UserId := c.GetInt64("user_id")
 // sesuaikan dengan key middleware JWT kamu

	// Siapkan variabel untuk menampung data produk asli dari database
	var produk models.Produk
	// Cari produk berdasarkan input.ProdukID; jika tidak ketemu, kirim 404
	if err := models.DB.First(&produk, input.ProdukId).Error; err != nil {
		// Kirim response HTTP 404 Not Found
		c.JSON(http.StatusNotFound, gin.H{"message": "Produk tidak ditemukan"})
		// Hentikan eksekusi fungsi
		return
	}

	// Cek apakah stok produk di database kosong (0 atau kurang)
	if produk.Stok <= 0 {
		// Tolak penambahan ke keranjang karena barang sudah habis
		c.JSON(http.StatusBadRequest, gin.H{"message": "Stok produk sedang habis"})
		// Hentikan eksekusi fungsi
		return
	}

	// Siapkan variabel untuk mengecek apakah barang ini sudah ada di keranjang user
	var cart models.Keranjang
	// Cari baris di tabel keranjangs yang cocok dengan user_id DAN produk_id
	err := models.DB.Where("user_id = ? AND produk_id = ?", UserId, input.ProdukId).First(&cart).Error

	// Jika err == nil, artinya produk SUDAH ada di dalam keranjang user
	if err == nil {
		// Hitung total jumlah jika jumlah lama di keranjang ditambah jumlah baru yang dikirim
		totalBaru := cart.Jumlah + input.Jumlah
		// Cek apakah total tersebut melebihi stok asli produk di database
		if totalBaru > produk.Stok {
			// Tolak dengan HTTP 400 dan kirim pesan jelas agar tampil di alert frontend
			c.JSON(http.StatusBadRequest, gin.H{
				"message": fmt.Sprintf("Maksimal pembelian %d barang (di keranjang sudah ada %d).", produk.Stok, cart.Jumlah),
			})
			// Hentikan eksekusi supaya data di database tetap di jumlah sebelumnya (tidak nambah)
			return
		}

		// Jika masih cukup, perbarui jumlah di keranjang dengan totalBaru
		cart.Jumlah = totalBaru
		// Simpan perubahan ke database MySQL
		models.DB.Save(&cart)
	} else {
		// Masuk ke sini jika produk BELUM ada di keranjang user
		// Cek apakah jumlah yang diminta langsung melebihi stok yang tersedia
		if input.Jumlah > produk.Stok {
			// Tolak dengan HTTP 400 beserta informasi sisa stok
			c.JSON(http.StatusBadRequest, gin.H{
				"message": fmt.Sprintf("Stok hanya tersedia %d barang.", produk.Stok),
			})
			// Hentikan eksekusi fungsi
			return
		}

		// Isi struct keranjang baru dengan user_id, produk_id, dan jumlah yang valid
	cart = models.Keranjang{
			UserId:   int64(UserId),
			ProdukId: int64(input.ProdukId),
			Jumlah:   input.Jumlah,
		}
		models.DB.Create(&cart)

	// Kirim response HTTP 200 OK beserta data keranjang terbaru jika semua proses berhasil
	c.JSON(http.StatusOK, gin.H{
		"message": "Berhasil ditambahkan ke keranjang",
		"data":    cart,
	})
}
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