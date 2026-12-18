package produkcontroller

import (
	"net/http"
	"time"

	models "github.com/RESKY753/Toko_online/models"
	"github.com/gin-gonic/gin"
	"gorm.io/gorm"
)

func Index(c *gin.Context){
var produk []models.Produk

models.DB.Find(&produk)

c.JSON(http.StatusOK, gin.H{"produk" : &produk})
}

type inputCreate struct{
NamaProduk string `json:"nama_produk" binding:"required"`
Deskripsi string `json:"deskripsi" binding:"required"`
Stok int `json:"stok" binding:"required"`
Harga int `json:"harga" binding:"required"`
CreatedAt time.Time `json:"created_at" `
UpdatedAt time.Time `json:"updated_at" `
}


func Create(c *gin.Context){
var produk models.Produk

var input inputCreate

if err := c.ShouldBindJSON(&input); err != nil {
	c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{ "message" : err.Error()})
	return
}

produk = models.Produk{
	NamaProduk : input.NamaProduk,
	Deskripsi : input.Deskripsi,
	Stok : input.Stok,
	Harga : input.Harga,
	CreatedAt : time.Now(),
	UpdatedAt : time.Now(),
}

models.DB.Create(&produk)

c.JSON(http.StatusOK, gin.H{"message": "produk berhasil ditambahkan"})

}

func Edit(c *gin.Context){
	var produk models.Produk

	id := c.Param("id")

	if err := models.DB.First(&produk, id).Error; err != nil {
		switch err {
		case gorm.ErrRecordNotFound :
			c.AbortWithStatusJSON(http.StatusNotFound, gin.H{"message" : "data tidak ditemukan"})
			return
		default:
			c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": err.Error()})
			return
		}
	}

	
	c.JSON(http.StatusOK, gin.H{"produk": &produk})
}

func Update(c *gin.Context){
	var produk models.Produk

	id:= c.Param("id")

	if err := c.ShouldBindBodyWithJSON(&produk); err != nil {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message" : err.Error() })
		return
	}

	var input inputCreate
	if err := c.ShouldBindBodyWithJSON(&input); err != nil{
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "field tidak boleh kosong", "produk": &input})
		return
	}


	if models.DB.Model(&produk).Where("id = ?", id).Updates(&produk).RowsAffected == 0 {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "tidak dapat mengubah data"})
		return
	}

	c.JSON(http.StatusOK, gin.H{"message": "data berhasil dirubah"})
}

func Delete(c *gin.Context){
	var produk models.Produk

	id := c.Param("id")

	result := models.DB.Where("id = ?", id).Delete(&produk)

	if err := result.Error; err != nil {
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message" : "gagal menghapus data masalah server"})
		return
	}

	if result.RowsAffected == 0 {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "data tidak ditemukan"})
		return
	}

	c.JSON(http.StatusOK, gin.H{"message": "Data berhasil dihapus"})
}
