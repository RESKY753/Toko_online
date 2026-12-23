package usercontroller

import (
	"log"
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

type UpdateUserInput struct {
	Username     *string `json:"username"`
	Email        *string `json:"email"`
	NoHP         *string `json:"no_hp"`
	JenisKelamin *string `json:"jenis_kelamin"`
	Alamat       *string `json:"alamat"`
}

func Update(c *gin.Context) {
	userID := c.GetInt64("user_id")
	if userID == 0 {
		c.AbortWithStatusJSON(http.StatusUnauthorized, gin.H{"message": "unauthorized"})
		return
	}

	var input UpdateUserInput
	if err := c.ShouldBindJSON(&input); err != nil {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": err.Error()})
		return
	}

	// Hanya masukkan field yang benar-benar dikirim (cegah mass assignment)
	updates := map[string]any{}
	if input.Username != nil {
		updates["username"] = *input.Username
	}
	if input.Email != nil {
		updates["email"] = *input.Email
	}
	if input.NoHP != nil {
		updates["no_hp"] = *input.NoHP
	}
	if input.JenisKelamin != nil {
		updates["jenis_kelamin"] = *input.JenisKelamin
	}
	if input.Alamat != nil {
		updates["alamat"] = *input.Alamat
	}

	if len(updates) == 0 {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "tidak ada data yang dikirim"})
		return
	}

	// Jalankan Updates CUKUP 1 KALI
	result := models.DB.Model(&models.User{}).Where("id = ?", userID).Updates(updates)
	if result.Error != nil {
		c.AbortWithStatusJSON(http.StatusConflict, gin.H{"message": "Username atau email sudah digunakan"})
		return
	}

	c.JSON(http.StatusOK, gin.H{"message": "data berhasil diubah"})
}

type UpdatePasswordInput struct {
	CurrentPassword string `json:"current_password" binding:"required"`
	Password        string `json:"password" binding:"required,min=8"`
}

func UpdatePassword(c *gin.Context) {
	userID := c.GetInt64("user_id")
	if userID == 0 {
		c.AbortWithStatusJSON(http.StatusUnauthorized, gin.H{"message": "unauthorized"})
		return
	}

	var input UpdatePasswordInput
	if err := c.ShouldBindJSON(&input); err != nil {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": err.Error()})
		return
	}

	var user models.User
	if err := models.DB.First(&user, userID).Error; err != nil {
		c.AbortWithStatusJSON(http.StatusNotFound, gin.H{"message": "user tidak ditemukan"})
		return
	}

	// Cek password lama
	if err := bcrypt.CompareHashAndPassword([]byte(user.Password), []byte(input.CurrentPassword)); err != nil {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "password saat ini salah"})
		return
	}

	// Hash password baru
	hashed, err := bcrypt.GenerateFromPassword([]byte(input.Password), bcrypt.DefaultCost)
	if err != nil {
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "gagal memproses password"})
		return
	}

	if err := models.DB.Model(&user).Update("password", string(hashed)).Error; err != nil {
    log.Println("UPDATE PASSWORD ERROR:", err) // lihat di terminal Go
    c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "gagal mengubah password: " + err.Error()})
    return
}

	c.JSON(http.StatusOK, gin.H{"message": "password berhasil diubah"})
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