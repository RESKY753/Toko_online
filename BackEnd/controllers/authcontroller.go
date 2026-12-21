// Menentukan nama package, harus sama dengan nama foldernya (controllers/authcontroller)
package authcontroller

// Blok import untuk semua library/package yang dipakai di file ini
import (
	"net/http" // Menyediakan konstanta status HTTP (200, 201, 400, 401, 409, 500, dll)
	"time"     // Dipakai untuk mengatur waktu kedaluwarsa token JWT

	"github.com/RESKY753/Toko_online/config" // Mengambil variabel JwtKey dari folder config project kamu
	"github.com/RESKY753/Toko_online/models" // Mengambil koneksi DB dan struct User dari folder models
	"github.com/gin-gonic/gin"               // Framework web Gin (Context, gin.H, routing)
	"github.com/golang-jwt/jwt/v5"           // Library untuk membuat token JWT
	"golang.org/x/crypto/bcrypt"             // Library untuk mengenkripsi (hash) & mencocokkan password
)

// Fungsi Register untuk mendaftarkan akun baru; c *gin.Context membawa data request & response
func Register(c *gin.Context) {
	// Membuat struct sementara khusus untuk menampung data JSON yang dikirim dari frontend/Postman
	var input struct {
		// Username wajib diisi, maksimal 40 karakter (sesuai varchar(40) di database)
		Username string `json:"username" binding:"required,max=40"`
		// Email wajib diisi, format harus email valid, maksimal 80 karakter
		Email string `json:"email" binding:"required,email,max=80"`
		// Password wajib diisi, minimal 6 karakter
		Password string `json:"password" binding:"required,min=6"`
		// NoHP bertipe string (supaya angka 0 di depan tidak hilang), wajib diisi, maksimal 15 karakter
		NoHP string `json:"no_hp" binding:"required,max=15"`
		// Alamat wajib diisi
		Alamat string `json:"alamat" binding:"required"`
		// JenisKelamin wajib diisi dan nilainya hanya boleh persis "Laki-laki" atau "Perempuan"
		JenisKelamin string `json:"jenis_kelamin" binding:"required,oneof=Laki-laki Perempuan"`
	}

	// Membaca JSON dari request body, memasukkannya ke &input, sekaligus menjalankan validasi binding
	if err := c.ShouldBindJSON(&input); err != nil {
		// Jika JSON rusak atau ada aturan validasi gagal, stop proses & kirim status 400 (Bad Request)
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{
			"message": "Data registrasi tidak valid",
			"error":   err.Error(), // Mengirim detail error validasi agar mudah dicek saat belajar/debug
		})
		// Menghentikan eksekusi fungsi agar kode di bawahnya tidak ikut jalan
		return
	}

	// Menyiapkan variabel penampung jumlah data (GORM Count wajib pakai tipe int64)
	var count int64
	// Menghitung berapa baris di tabel users yang email-nya sama dengan input.Email
	if err := models.DB.Model(&models.User{}).Where("email = ?", input.Email).Count(&count).Error; err != nil {
		// Jika query ke database bermasalah, stop & kirim status 500 (Internal Server Error)
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "Terjadi kesalahan pada server"})
		return
	}
	// Jika count lebih dari 0, artinya email tersebut sudah dipakai akun lain
	if count > 0 {
		// Kirim status 409 (Conflict) karena data bentrok/duplikat
		c.AbortWithStatusJSON(http.StatusConflict, gin.H{"message": "Email sudah terdaftar"})
		return
	}

	// Mengubah password asli jadi teks acak (hash) memakai bcrypt; input harus diubah ke []byte
	hashedPassword, err := bcrypt.GenerateFromPassword([]byte(input.Password), bcrypt.DefaultCost)
	// Jika proses hashing gagal, stop & kirim error 500
	if err != nil {
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "Gagal memproses password"})
		return
	}

	// Membuat variabel user baru dari struct models.User untuk disimpan ke database
	user := models.User{
		Username:     input.Username,        // Mengisi kolom username dari input
		Email:        input.Email,           // Mengisi kolom email dari input
		Password:     string(hashedPassword), // Mengubah hasil hash []byte ke string agar bisa masuk ke DB
		NoHP:         input.NoHP,            // Mengisi kolom no_hp dari input
		Alamat:       input.Alamat,          // Mengisi kolom alamat dari input
		JenisKelamin: input.JenisKelamin,    // Mengisi kolom jenis_kelamin dari input
		Role:         "customer",            // Hardcode jadi "customer" agar orang luar tidak bisa daftar sebagai admin
	}

	// Menyimpan struct user ke tabel users (&user dipakai agar GORM sekalian mengisi ID & timestamp hasil insert)
	if err := models.DB.Create(&user).Error; err != nil {
		// Jika gagal simpan ke DB, stop & kirim status 500
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "Gagal mendaftarkan akun"})
		return
	}

	// Mengirim response sukses dengan status 201 (Created) dan data user tanpa menyertakan password
	c.JSON(http.StatusCreated, gin.H{
		"message": "Registrasi berhasil",
		"data": gin.H{
			"id":            user.ID,           // ID baru yang otomatis dibuat oleh MySQL
			"username":      user.Username,     // Username yang tersimpan
			"email":         user.Email,        // Email yang tersimpan
			"no_hp":         user.NoHP,         // No HP yang tersimpan
			"alamat":        user.Alamat,       // Alamat yang tersimpan
			"jenis_kelamin": user.JenisKelamin, // Jenis kelamin yang tersimpan
			"role":          user.Role,         // Role yang tersimpan ("customer")
		},
	})
}

// Fungsi Login untuk mengecek akun dan membuat token JWT (sesi login)
func Login(c *gin.Context) {
	// Struct sementara untuk menampung email dan password dari request login
	var input struct {
		// Email wajib diisi dan harus berformat email valid
		Email string `json:"email" binding:"required,email"`
		// Password wajib diisi
		Password string `json:"password" binding:"required"`
	}

	// Membaca JSON body ke &input dan memvalidasinya
	if err := c.ShouldBindJSON(&input); err != nil {
		// Jika email/password kosong atau format email salah, kirim status 400
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "Email dan password wajib diisi dengan benar"})
		return
	}

	// Menyiapkan variabel kosong bertipe models.User untuk menampung hasil pencarian dari DB
	var user models.User
	// Mencari 1 user pertama yang email-nya cocok; jika tidak ada (err != nil), hentikan proses
	if err := models.DB.Where("email = ?", input.Email).First(&user).Error; err != nil {
		// Kirim 401 (Unauthorized) dengan pesan umum agar orang lain tidak bisa menebak email mana yang terdaftar
		c.AbortWithStatusJSON(http.StatusUnauthorized, gin.H{"message": "Email atau password salah"})
		return
	}

	// Membandingkan hash password di database dengan password asli dari input
	// Jika tidak cocok, bcrypt mengembalikan error
	if err := bcrypt.CompareHashAndPassword([]byte(user.Password), []byte(input.Password)); err != nil {
		// Kirim status 401 (Unauthorized) jika password salah
		c.AbortWithStatusJSON(http.StatusUnauthorized, gin.H{"message": "Email atau password salah"})
		return
	}

	// Menyiapkan isi data (payload/claims) yang akan ditaruh di dalam token JWT
	claims := jwt.MapClaims{
		"user_id": user.ID,                               // Menyimpan ID user agar endpoint lain tahu siapa yang akses
		"role":    user.Role,                             // Menyimpan role untuk cek hak akses (admin/customer)
		"exp":     time.Now().Add(24 * time.Hour).Unix(), // Waktu kedaluwarsa token: 24 jam dari sekarang (format Unix timestamp)
	}

	// Membuat objek token JWT baru dengan algoritma enkripsi tanda tangan HS256 dan isi claims di atas
	token := jwt.NewWithClaims(jwt.SigningMethodHS256, claims)
	// Menandatangani token memakai kunci rahasia config.JwtKey sehingga berubah jadi string JWT siap kirim
	tokenString, err := token.SignedString(config.JwtKey)
	// Jika pembuatan/penandatanganan token gagal, stop & kirim error 500
	if err != nil {
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "Gagal membuat token"})
		return
	}

	// Mengirim status 200 (OK) beserta token JWT dan info dasar user (tanpa password)
	c.JSON(http.StatusOK, gin.H{
		"message": "Login berhasil",
		"token":   tokenString, // Token ini disimpan Laravel di session dan dikirim lewat header Bearer
		"user": gin.H{
			"id":       user.ID,       // ID user
			"username": user.Username, // Nama/username user
			"email":    user.Email,    // Email user
			"role":     user.Role,     // Role user
		},
	})
}