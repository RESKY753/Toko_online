package produkcontroller

import (
	"errors"        // Dipakai untuk membandingkan jenis error (errors.Is)
	"fmt"           // Dipakai untuk merangkai teks/nama file dengan format tertentu (fmt.Sprintf)
	"net/http"      // Menyediakan konstanta status HTTP (201, 400, 500) dan error http.ErrMissingFile
	"os"            // Dipakai untuk urusan folder/file di sistem operasi (membuat folder uploads)
	"path/filepath" // Dipakai untuk mengolah path file & mengambil ekstensi (.jpg, .png) dengan aman di Windows/Linux
	"strconv"       // Singkatan "string conversion", dipakai mengubah teks angka ke integer
	"strings"       // Dipakai untuk manipulasi teks, di sini mengubah huruf jadi kecil semua (ToLower)
	"time"          // Dipakai untuk mengambil waktu sekarang sebagai angka unik nama file
	"gorm.io/gorm"
	"github.com/RESKY753/Toko_online/models" // Mengambil koneksi DB dan struct Produk dari folder models
	"github.com/gin-gonic/gin"               // Framework web Gin (Context, PostForm, FormFile, gin.H)
)

func Index(c *gin.Context) {
	var produk []models.Produk

	// Tanda & di sini WAJIB tetap ada agar GORM bisa mengisi slice produk
	if err := models.DB.Where("status = ? ", "aktif").Find(&produk).Error; err != nil {
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "Gagal mengambil data produk"})
		return
	}

	// Hapus tanda & sebelum produk (karena tidak perlu mengirim pointer slice ke JSON)
	c.JSON(http.StatusOK, gin.H{"produk": produk})
}

func Arsip(c *gin.Context){
	var produk []models.Produk

	if err:= models.DB.Where("status = ?", "nonaktif").Find(&produk).Error; err != nil {
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "gagal memuat data"})
		return
	}

	c.JSON(http.StatusOK , gin.H{"produk" : &produk})
}



type inputCreate struct{
NamaProduk string `json:"nama_produk" binding:"required"`
Deskripsi string `json:"deskripsi" binding:"required"`
Stok int `json:"stok" binding:"required"`
Harga int `json:"harga" binding:"required"`
CreatedAt time.Time `json:"created_at" `
UpdatedAt time.Time `json:"updated_at" `
}


// Fungsi Create untuk menambah produk baru sekaligus menerima upload gambar (format form-produk)
func Create(c *gin.Context) {
	// 1. Mengambil nilai teks dari form-produk berdasarkan key (pengganti ShouldBindJSON saat ada upload file)
	// Nilai yang dikembalikan c.PostForm selalu bertipe string
	namaProduk := c.PostForm("nama_produk")
	// Mengambil nilai harga dalam bentuk string (misal "15000")
	hargaStr := c.PostForm("harga")
	// Mengambil nilai stok dalam bentuk string (misal "10")
	stokStr := c.PostForm("stok")

	// Mengecek apakah ada salah satu input wajib yang kosong ("" berarti tidak diisi / key tidak dikirim)
	if namaProduk == "" || hargaStr == "" || stokStr == "" {
		// Hentikan proses dan kirim response 400 (Bad Request) jika ada field wajib yang kosong
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "nama_produk, harga, dan stok wajib diisi"})
		// Wajib return supaya baris kode di bawahnya tidak ikut dijalankan
		return
	}

	// strconv.Atoi ("ASCII to Integer") mengubah string hargaStr menjadi angka bertipe int
	harga, err := strconv.Atoi(hargaStr)
	// Jika gagal diubah (misal user ngetik "abc") ATAU angkanya 0 ke bawah, tolak request
	if err != nil || harga <= 0 {
		// Kirim error 400 karena harga produk tidak boleh huruf, 0, atau minus
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "Harga harus berupa angka lebih dari 0"})
		return
	}

	// Mengubah string stokStr menjadi angka bertipe int
	stok, err := strconv.Atoi(stokStr)
	// Jika bukan angka ATAU angkanya minus (stok 0 masih boleh kalau barang habis), tolak request
	if err != nil || stok < 0 {
		// Kirim error 400 ke client
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "Stok harus berupa angka 0 atau lebih"})
		return
	}

	// 2. Menyiapkan nilai default kosong untuk kolom gambar (kalau admin menambah produk tanpa foto)
	gambarPath := ""

	// Mencoba mengambil file yang di-upload pada key "gambar" di form-produk
	file, err := c.FormFile("gambar")
	// Jika ada error DAN errornya BUKAN karena file memang tidak dikirim (ErrMissingFile), berarti file rusak/gagal terbaca
	if err != nil && !errors.Is(err, http.ErrMissingFile) {
		// Hentikan proses & kirim status 400
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "File gambar gagal dibaca"})
		return
	}

	// Jika err == nil, artinya user benar-benar mengirim file gambar -> lanjut validasi & simpan
	if err == nil {
		// Mengecek ukuran file (dalam byte); 2 * 1024 * 1024 byte = 2 MiB (±2 MB)
		if file.Size > 2*1024*1024 {
			// Tolak jika file lebih besar dari batas 2 MB agar disk server tidak cepat penuh
			c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "Ukuran gambar maksimal 2 MB"})
			return
		}

		// filepath.Ext mengambil ekstensi dari nama file asli (misal "foto.PNG" -> ".PNG")
		// strings.ToLower mengubahnya jadi huruf kecil semua (".PNG" -> ".png") biar pengecekannya konsisten
		ext := strings.ToLower(filepath.Ext(file.Filename))
		// Whitelist: hanya izinkan ekstensi gambar umum; selain itu ditolak
		if ext != ".jpg" && ext != ".jpeg" && ext != ".png" && ext != ".webp" {
			// Kirim error 400 kalau user iseng upload .pdf, .exe, .php, dll
			c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "Format gambar harus jpg, jpeg, png, atau webp"})
			return
		}

		// Membuat folder "uploads" di dalam folder tempat server Go dijalankan; kalau sudah ada, tidak error
		// os.ModePerm memberikan izin penuh (0777) saat folder baru dibuat
		if err := os.MkdirAll("uploads", os.ModePerm); err != nil {
			// Jika gagal membuat folder (misal masalah izin disk), kirim status 500 (Internal Server Error)
			c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "Gagal membuat folder uploads"})
			return
		}

		// time.Now().UnixNano() menghasilkan angka waktu sampai hitungan nanodetik agar nama file hampir mustahil bentrok
		// fmt.Sprintf("%d%s", ...) menggabungkan angka (%d) + ekstensi (%s), contoh: "1766044680123456.jpg"
		namaFile := fmt.Sprintf("%d%s", time.Now().UnixNano(), ext)
		// filepath.Join menggabungkan folder & nama file sesuai pemisah OS (di Windows jadi "uploads\1766044680123456.jpg")
		lokasiSimpan := filepath.Join("uploads", namaFile)

		// Menyimpan isi file yang di-upload ke path lokasiSimpan di harddisk folder BackEnd
		if err := c.SaveUploadedFile(file, lokasiSimpan); err != nil {
			// Jika proses tulis file ke disk gagal, kirim status 500
			c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "Gagal menyimpan gambar"})
			return
		}

		// Menyimpan versi URL-nya ke variabel gambarPath memakai garis miring biasa '/' (bukan '\' Windows)
		// supaya cocok saat digabung di Laravel jadi "http://localhost:8080/uploads/1766044680123456.jpg"
		gambarPath = "/uploads/" + namaFile
	}

	// 3. Memasukkan seluruh produk ke struct models.Produk untuk disimpan ke tabel produks
	// Sesuaikan nama field & tipe produk (misal int64(harga)) kalau di struct Produk kamu berbeda
	produk := models.Produk{
		NamaProduk: namaProduk, // Mengisi kolom nama_produk
		Harga:      harga,      // Mengisi kolom harga (sudah bertipe int)
		Stok:       stok,       // Mengisi kolom stok (sudah bertipe int)
		Gambar:     gambarPath, // Mengisi kolom gambar (berisi "/uploads/..." atau "" jika tanpa foto)
	}

	// Menjalankan INSERT ke produkbase; pakai &produk agar GORM sekalian mengisi ID baru yang di-generate MySQL
	if err := models.DB.Create(&produk).Error; err != nil {
		// Jika query INSERT gagal, hentikan & kirim error 500
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "Gagal menyimpan produk"})
		return
	}

	// Jika semua lancar, kirim response status 201 (Created) beserta produk produk yang baru tersimpan
	c.JSON(http.StatusCreated, gin.H{
		"message": "Produk berhasil ditambahkan",
		"produk":    produk,
	})
}

func Edit(c *gin.Context){
	var produk models.Produk

	id := c.Param("id")

	if err := models.DB.First(&produk, id).Error; err != nil {
		switch err {
		case gorm.ErrRecordNotFound :
			c.AbortWithStatusJSON(http.StatusNotFound, gin.H{"message" : "produk tidak ditemukan"})
			return
		default:
			c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": err.Error()})
			return
		}
	}

	
	c.JSON(http.StatusOK, gin.H{"produk": &produk})
}


// Fungsi Update untuk mengubah data produk dan/atau mengganti foto produk (PUT /produks/:id)
func Update(c *gin.Context) {
	// 1. Ambil parameter :id dari URL, lalu pastikan isinya angka bulat positif
	idStr := c.Param("id")
	id, err := strconv.ParseInt(idStr, 10, 64)
	if err != nil || id <= 0 {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "ID produk tidak valid"})
		return
	}

	// 2. Cari dulu data produk lama di database berdasarkan id
	var produk models.Produk
	if err := models.DB.First(&produk, id).Error; err != nil {
		// Kalau memang barisnya tidak ada di tabel, balas 404
		if errors.Is(err, gorm.ErrRecordNotFound) {
			c.AbortWithStatusJSON(http.StatusNotFound, gin.H{"message": "Produk tidak ditemukan"})
			return
		}
		// Kalau errornya dari koneksi/query database, balas 500
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "Gagal mengambil data produk"})
		return
	}

	// 3. Ambil input teks dari form-data; ubah field produk HANYA kalau field itu ikut dikirim (tidak kosong)
	if namaProduk := strings.TrimSpace(c.PostForm("nama_produk")); namaProduk != "" {
		produk.NamaProduk = namaProduk
	}

	if deskripsi := strings.TrimSpace(c.PostForm("deskripsi")); deskripsi != "" {
		produk.Deskripsi = deskripsi
	}

	if hargaStr := strings.TrimSpace(c.PostForm("harga")); hargaStr != "" {
		harga, err := strconv.Atoi(hargaStr)
		if err != nil || harga <= 0 {
			c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "Harga harus berupa angka lebih dari 0"})
			return
		}
		produk.Harga = harga // Ganti jadi int64(harga) jika di models.Produk bertipe int64
	}

	if stokStr := strings.TrimSpace(c.PostForm("stok")); stokStr != "" {
		stok, err := strconv.Atoi(stokStr)
		if err != nil || stok < 0 {
			c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "Stok harus berupa angka 0 atau lebih"})
			return
		}
		produk.Stok = stok // Ganti jadi int64(stok) jika di models.Produk bertipe int64
	}

	// Urutan jalan baris ini (dari dalam ke luar):
// 1. c.PostForm("kategori") -> ambil nilai teks dari form-data dengan key "kategori"
// 2. strings.TrimSpace(...) -> hapus spasi berlebih di awal & akhir (misal " Elektronik " -> "Elektronik")
// 3. strings.ToLower(...)   -> ubah huruf jadi kecil semua (misal "Elektronik" -> "elektronik")
// 4. kategori := ...        -> simpan hasil akhirnya ke variabel sementara bernama kategori
// 5. ; kategori != ""       -> cek apakah hasilnya tidak kosong ("" = kosong / tidak dikirim)
if kategori := strings.ToLower(strings.TrimSpace(c.PostForm("kategori"))); kategori != "" {
	// Hanya jalan kalau kategori ada isinya:
	// timpa field Kategori di struct produk dengan nilai baru (kalau kosong, nilai lama tetap aman)
	produk.Kategori = kategori
} // Penutup blok if; di sini variabel "kategori" otomatis hilang (tidak bisa dipakai di luar if)


	// 4. Catat path foto lama, lalu siapkan penampung lokasi file baru di disk
	gambarLama := produk.Gambar
	gambarBaru := ""

	// Baca file dari key "gambar" (sifatnya opsional saat update)
	file, err := c.FormFile("gambar")
	if err != nil && !errors.Is(err, http.ErrMissingFile) {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "File gambar gagal dibaca"})
		return
	}

	// Kalau admin memang meng-upload gambar baru (err == nil), validasi & simpan
	if err == nil {
		// Batasi ukuran maksimal 2 MB
		if file.Size > 2*1024*1024 {
			c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "Ukuran gambar maksimal 2 MB"})
			return
		}

		// Validasi ekstensi gambar
		ext := strings.ToLower(filepath.Ext(file.Filename))
		if ext != ".jpg" && ext != ".jpeg" && ext != ".png" && ext != ".webp" {
			c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "Format gambar harus jpg, jpeg, png, atau webp"})
			return
		}

		// Buat folder uploads kalau belum ada
		if err := os.MkdirAll("uploads", os.ModePerm); err != nil {
			c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "Gagal membuat folder uploads"})
			return
		}

		// Bikin nama unik & simpan file baru ke folder uploads (foto lama belum dihapus dulu)
		namaFile := fmt.Sprintf("%d%s", time.Now().UnixNano(), ext)
		lokasiSimpan := filepath.Join("uploads", namaFile)
		if err := c.SaveUploadedFile(file, lokasiSimpan); err != nil {
			c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "Gagal menyimpan gambar baru"})
			return
		}

		// Simpan path lokal untuk berjaga-jaga kalau DB gagal (rollback file), dan update path URL di struct
		gambarBaru = lokasiSimpan
		produk.Gambar = "/uploads/" + namaFile
	}

	// 5. Simpan seluruh perubahan produk ke database (pakai Save agar stok 0 ikut tersimpan)
	if err := models.DB.Save(&produk).Error; err != nil {
		// Jika simpan ke DB gagal padahal file baru sudah tersimpan, hapus file barunya agar tidak menumpuk
		if gambarBaru != "" {
			_ = os.Remove(gambarBaru)
		}
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": err.Error()})
		return
	}

	// 6. Setelah DB sukses ter-update, hapus foto lama jika memang ada foto baru dan foto lama tersimpan lokal
	if gambarBaru != "" && strings.HasPrefix(gambarLama, "/uploads/") {
		// filepath.Base memastikan yang diambil hanya nama filenya saja (misal "12345.jpg")
		fileLama := filepath.Join("uploads", filepath.Base(gambarLama))
		// Tanda '_' artinya error hapus sengaja diabaikan (misal file lamanya memang sudah tidak ada di folder)
		_ = os.Remove(fileLama)
	}

	// Kirim status 200 (OK) beserta data produk terbaru
	c.JSON(http.StatusOK, gin.H{
		"message": "Produk berhasil diperbarui",
		"data":    produk,
	})
}

func SoftDelete(c *gin.Context) {
	var produk models.Produk

	// Struct untuk menampung JSON dari Laravel (nama variabel huruf besar biar rapi, hindari nama sama dengan field)
	var input struct {
		Status string `json:"status" binding:"required"`
	}

	id := c.Param("id")

	// 1. Ambil value status dari request JSON
	if err := c.ShouldBindJSON(&input); err != nil {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "status wajib diisi"})
		return
	}

	// 2. Cari dulu data produknya
	if err := models.DB.First(&produk, id).Error; err != nil {
		if errors.Is(err, gorm.ErrRecordNotFound) {
			c.AbortWithStatusJSON(http.StatusNotFound, gin.H{"message": "produk tidak ditemukan"})
			return
		}
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "gagal mengambil data produk"})
		return
	}

	// 3. Update kolom status sesuai value dari input (soft delete manual)
	if err := models.DB.Model(&produk).Update("status", input.Status).Error; err != nil {
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "gagal mengupdate status produk"})
		return
	}

	c.JSON(http.StatusOK, gin.H{
		"message": "status produk berhasil diupdate",
		"status":  input.Status,
	})
}
func Pulihkan(c *gin.Context) {
	var produk models.Produk

	// Struct untuk menampung JSON dari Laravel (nama variabel huruf besar biar rapi, hindari nama sama dengan field)
	var input struct {
		Status string `json:"status" binding:"required"`
	}

	id := c.Param("id")

	// 1. Ambil value status dari request JSON
	if err := c.ShouldBindJSON(&input); err != nil {
		c.AbortWithStatusJSON(http.StatusBadRequest, gin.H{"message": "status wajib diisi"})
		return
	}

	// 2. Cari dulu data produknya
	if err := models.DB.First(&produk, id).Error; err != nil {
		if errors.Is(err, gorm.ErrRecordNotFound) {
			c.AbortWithStatusJSON(http.StatusNotFound, gin.H{"message": "produk tidak ditemukan"})
			return
		}
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "gagal mengambil data produk"})
		return
	}

	// 3. Update kolom status sesuai value dari input (soft delete manual)
	if err := models.DB.Model(&produk).Update("status", input.Status).Error; err != nil {
		c.AbortWithStatusJSON(http.StatusInternalServerError, gin.H{"message": "gagal mengupdate status produk"})
		return
	}

	c.JSON(http.StatusOK, gin.H{
		"message": "produk berhasil dipulihkan",
		"status":  input.Status,
	})
}