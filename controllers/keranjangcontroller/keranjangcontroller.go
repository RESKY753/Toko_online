package keranjangcontroller

import (
	"net/http"

	models "github.com/RESKY753/Toko_online/models"
	"github.com/gin-gonic/gin"
)
func Index(c *gin.Context) {
	var keranjang []models.Keranjang

	//akan diganti kalau sudah tersambung dengan frond end yang nanti oengambilan aidnya diambil dari sesi login
	var input struct {
		UserId uint `json:"user_id" binding:"required"`
	}

	// 1. Tangkap data JSON dari request terlebih dahulu!
	if err := c.ShouldBindJSON(&input); err != nil {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "user_id wajib diisi"})
		return
	}

	// 2. Masukkan input.UserId (angkanya), bukan struct-nya, dan tambahkan " = ?"
	if err := models.DB.Preload("User").Preload("Produk").Where("user_id = ?", input.UserId).Find(&keranjang).Error; err != nil {
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "Gagal mengambil data keranjang"})
		return
	}

	c.JSON(http.StatusOK, gin.H{"keranjang": keranjang})
}

func Create(c *gin.Context) {
	// Samakan tipe data UserId & ProdukId di bawah dengan struct models.Keranjang milikmu
	var input struct {
		UserId   int64 `json:"user_id" binding:"required"`
		ProdukId int64 `json:"produk_id" binding:"required"`
	}

	// 1. Gunakan ShouldBindJSON
	if err := c.ShouldBindJSON(&input); err != nil {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "user_id dan produk_id wajib diisi"})
		return
	}

	// 2. Masukkan ke struct model (CreatedAt & UpdatedAt otomatis diisi GORM)
	keranjang := models.Keranjang{
		UserId:   input.UserId,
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
	var input struct {
		UserId   int64 `json:"user_id" binding:"required"`
		ProdukId int64 `json:"produk_id" binding:"required"`
		Jumlah   int   `json:"jumlah"` // pakai int agar 0 tetap bisa masuk (jangan binding:"required" kalau mau support 0/hapus)
	}

	if err := c.ShouldBindJSON(&input); err != nil {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "Format input tidak valid"})
		return
	}

	var keranjang models.Keranjang
	// Cek dulu datanya ada atau tidak
	if err := models.DB.Where("user_id = ? AND produk_id = ?", input.UserId, input.ProdukId).First(&keranjang).Error; err != nil {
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
	// 1. Siapkan struct untuk menampung data JSON dari frontend
	var input struct {
		UserId   int64 `json:"user_id" binding:"required"`
		ProdukId int64 `json:"produk_id" binding:"required"`
	}

	// 2. Baca JSON dari request body lalu masukkan ke variabel input.
	// Kalau ada yang kosong atau formatnya salah, langsung stop & kirim error 400.
	if err := c.ShouldBindJSON(&input); err != nil {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "user_id dan produk_id wajib diisi"})
		return
	}

	// 3. Siapkan variabel penampung untuk data yang mau dicek dari database
	var keranjang models.Keranjang

	// 4. Cari data di tabel keranjang berdasarkan user_id & produk_id.
	// Kalau nggak ketemu, kirim error 404 (Not Found) dan stop.
	if err := models.DB.Where("user_id = ? AND produk_id = ?", input.UserId, input.ProdukId).First(&keranjang).Error; err != nil {
		c.AbortWithStatusJSON(http.StatusNotFound, gin.H{"message": "Produk tidak ditemukan di keranjang"})
		return
	}

	// 5. Hapus data keranjang yang tadi sudah ditemukan.
	// Nggak perlu Where() lagi karena &keranjang sudah punya ID-nya dari langkah 4.
	if err := models.DB.Delete(&keranjang).Error; err != nil {
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "Tidak dapat menghapus produk"})
		return
	}

	// 6. Kirim response sukses
	c.JSON(http.StatusOK, gin.H{"message": "Produk berhasil dihapus"})
}