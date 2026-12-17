package pesanancontroller

import (
	"net/http"

	models "github.com/RESKY753/Toko_online/models"
	"github.com/gin-gonic/gin"
)

func Index(c *gin.Context) { // Mendefinisikan handler Gin bernama Index dengan context c (request & response)
	var input struct { // Membuat variabel struct sementara untuk menampung data JSON masuk
		UserId int `json:"user_id" binding:"required"` // Field UserId (int), mapping dari JSON "user_id", wajib diisi
	} // Penutup struct input

	if err := c.ShouldBindJSON(&input); err != nil { // Bind JSON body ke &input & cek apakah gagal/validasi error
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "user id tidak ada"}) // Kirim response 400 Bad Request + pesan error JSON
		return // Hentikan eksekusi fungsi agar tidak lanjut ke database
	} // Penutup if validasi JSON

	var pesanan []models.Pesanan // Menyiapkan slice kosong untuk menampung banyak data Pesanan dari DB

	if err := models.DB.Where("user_id = ?", input.UserId).Find(&pesanan).Error; err != nil { // Query DB: SELECT * WHERE user_id = ? lalu simpan ke &pesanan & cek error
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "gagal mengambil data pesanan"}) // Kirim response 500 Internal Server Error + pesan gagal
		return // Hentikan eksekusi fungsi
	} // Penutup if error database

	c.JSON(http.StatusOK, gin.H{"pesanan": pesanan}) // Kirim response 200 OK berisi data pesanan dalam format JSON
} // Penutup fungsi Index

func Create(c *gin.Context) { // Mendefinisikan handler Create di Gin
	var input struct { // Struct untuk menampung data JSON dari client
		UserId   int64 `json:"user_id" binding:"required"`   // ID user yang memesan (wajib diisi)
		ProdukId int64 `json:"produk_id" binding:"required"` // ID produk yang dibeli (wajib diisi)
		Qty      int64 `json:"qty" binding:"required,min=1"` // Jumlah beli, wajib & minimal 1
		// Total dihapus dari input karena akan dihitung di backend
	} // Penutup struct input

	if err := c.ShouldBindJSON(&input); err != nil { // Bind JSON ke &input & validasi
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "kolom wajib diisi"}) // Response 400 jika gagal
		return // Hentikan fungsi
	} // Penutup if validasi

	var produk models.Produk // Menyiapkan variabel produk untuk menampung data dari tabel produk
	if err := models.DB.First(&produk, input.ProdukId).Error; err != nil { // Cari produk di DB berdasarkan input.ProdukId
		c.AbortWithStatusJSON(http.StatusNotFound, gin.H{"message": "produk tidak ditemukan"}) // Response 404 jika produk tidak ada
		return // Hentikan fungsi
	} // Penutup if cari produk

	totalHarga := int64(produk.Harga) * input.Qty // Hitung total: Harga dari DB dikali Qty dari input

	pesanan := models.Pesanan{ // Membuat objek pesanan baru
		UserId:   input.UserId,   // Isi UserId dari input
		ProdukId: input.ProdukId, // Isi ProdukId dari input
		Qty:      input.Qty,      // Isi Qty dari input
		Total:    totalHarga,     // Isi Total dari hasil perkalian di atas
	} // Penutup objek pesanan

	if err := models.DB.Create(&pesanan).Error; err != nil { // Simpan data pesanan ke database
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "gagal membuat pesanan"}) // Response 500 jika gagal simpan
		return // Hentikan fungsi
	} // Penutup if simpan DB

	c.JSON(http.StatusOK, gin.H{ // Kirim response 200 OK
		"message": "data berhasil ditambahkan", // Pesan sukses
		"pesanan": pesanan,                     // (Opsional) kirim balik data pesanan biar client tahu totalnya
	}) // Penutup JSON response
} // Penutup fungsi Create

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

func Creat1e(c *gin.Context){

}
func Create1(c *gin.Context){

}