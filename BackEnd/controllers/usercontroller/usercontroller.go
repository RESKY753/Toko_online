package usercontroller

import (
	"net/http"
	"time"

	"github.com/RESKY753/Toko_online/models"
	"github.com/gin-gonic/gin"
	"golang.org/x/crypto/bcrypt"
	"gorm.io/gorm"
)

func Index(c *gin.Context){
	var user []models.User
	
	models.DB.Find(&user)

	c.JSON(http.StatusOK, gin.H{ "user": &user})

}

func IndexById(c *gin.Context){
	var user models.User
	Id := c.GetInt64("user_id")

	if err := models.DB.Where("id = ?", Id).First(&user).Error; err != nil {
		c.AbortWithStatusJSON(http.StatusNotFound, gin.H{"message" : "user tidak ditemukan"})
		return
	}

	c.JSON(http.StatusOK, gin.H{ "user" : user})
}

func Create(c *gin.Context){
	var user models.User

	var input struct{
		Username     string    `json:"username" binding:"required"`
		Email        string    `json:"email"  binding:"required"`
		Password     string    `json:"password"  binding:"required"` // json:"-" agar password tidak bocor saat GET user
		NoHP         string    `json:"no_hp"  binding:"required"`
		Alamat       string    `json:"alamat"  binding:"required"`
		JenisKelamin string    `json:"jenis_kelamin"  binding:"required"`
		Role         string    `json:"role"  binding:"required"`
		CreatedAt    time.Time `json:"created_at" `
		UpdatedAt    time.Time `json:"updated_at" `
	}

	if err := c.ShouldBindJSON(&input); err != nil {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": err.Error()})
		return
	}

	// Mengenkripsi password siswa baru dengan bcrypt sebelum masuk database
	hashedPassword, _ := bcrypt.GenerateFromPassword([]byte(input.Password), bcrypt.DefaultCost)

	// Set default role menjadi 'siswa' jika tidak dikirimkan
	role := input.Role
	if role == "" {
		role = "customer"
	}

	// Membuat objek User baru
	user = models.User{
		Username: input.Username,
		Email: input.Email,
		Password: string(hashedPassword),
		NoHP: input.NoHP,
		Alamat: input.Alamat,
		JenisKelamin: input.JenisKelamin,
		Role:     role,
		CreatedAt: time.Now(),
		UpdatedAt: time.Now(),

	}

	// Menyimpan ke database; gagal jika username sudah ada
	if err := models.DB.Create(&user).Error; err != nil {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "Username sudah digunakan"})
		return
	}

	c.JSON(http.StatusOK, gin.H{"message": "User berhasil ditambahkan", "user": user})
}

func Edit(c *gin.Context){
	var user models.User

	id:= c.Param("id")

	if err := models.DB.First(&user, id).Error; err != nil {
		switch err {
		case gorm.ErrRecordNotFound:
			c.AbortWithStatusJSON(http.StatusNotFound, gin.H{"message": "data tidak ditemukan"})
			return
		default:
			c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": err.Error()})
			return
		}
	}

	c.JSON(http.StatusOK, gin.H{"user": &user})
}

func Update(c *gin.Context){
	var user models.User

	id := c.Param("id")

	if err := c.ShouldBindJSON(&user); err != nil {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": err.Error()})
		return
	}

	if err := models.DB.Model(&user).Where("id = ?", id).Updates(&user).Error; err != nil {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "Username sudah digunakan"})
		return
	}

	if models.DB.Model(&user).Where("id = ?", id).Updates(&user).RowsAffected == 0 {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message" : "tidak dapat mengubah data"})
		return
	}

	c.JSON(http.StatusOK, gin.H{"message" : "data berhasil diubah"})
}

func Delete(c *gin.Context){
	var user models.User

	id := c.Param("id")

	result := models.DB.Where("id = ?", id).Delete(&user)

	// internal server error
	if result.Error != nil{
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message" : "gagal menghapus data masalah server"})
		return
	}

	if result.RowsAffected == 0 {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "data tersebut tidak ditemukan"})
		return
	}

	// time.Sleep(2 * time.Second)
	c.JSON(http.StatusOK, gin.H{"message": "data berhasil dihapus"})
}