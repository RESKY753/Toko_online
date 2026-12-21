package keranjangcontroller

import (
	"net/http"

	models "github.com/RESKY753/Toko_online/models"
	"github.com/gin-gonic/gin"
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

func Create(c *gin.Context) {
	UserId := c.GetInt64("user_id")
	// Samakan tipe data UserId & ProdukId di bawah dengan struct models.Keranjang milikmu
	var input struct {
		ProdukId int64 `json:"produk_id" binding:"required"`
	}

	// 1. Gunakan ShouldBindJSON
	if err := c.ShouldBindJSON(&input); err != nil {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "user_id dan produk_id wajib diisi"})
		return
	}

	// 2. Masukkan ke struct model (CreatedAt & UpdatedAt otomatis diisi GORM)
	keranjang := models.Keranjang{
		UserId:   UserId,
		ProdukId: input.ProdukId,
	}

	// 3. Simpan ke database (ini membuat variabel keranjang terpakai & hilang merahnya)
	if err := models.DB.Preload("User").Preload("Produk").Create(&keranjang).Error; err != nil {
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "Gagal menyimpan ke keranjang"})
		return
	}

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