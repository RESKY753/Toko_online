package helpers // Menandakan file ini berada di dalam package helpers (kumpulan fungsi bantuan)

import ( // Membuka blok import package yang dibutuhkan
	"bytes"         // Package untuk membungkus []byte JSON menjadi io.Reader agar bisa dikirim lewat HTTP request
	"encoding/json" // Package untuk mengubah data Go ke JSON (Marshal) dan membaca JSON ke struct Go (Decode)
	"fmt"           // Package untuk membuat format string dan pesan error (fmt.Errorf)
	"net/http"      // Package bawaan Go untuk melakukan HTTP request ke server luar (Midtrans)
	"os"            // Package untuk membaca environment variable dari file .env
	"time"          // Package untuk mengatur durasi waktu timeout request
) // Menutup blok import

func RequestMidtransSnap(orderID string, grossAmount int64) (string, string, error) { // Fungsi yang menerima orderID & total bayar, lalu mengembalikan (snapToken, redirectURL, error)
	serverKey := os.Getenv("MIDTRANS_SERVER_KEY") // Mengambil nilai MIDTRANS_SERVER_KEY dari file .env yang sudah di-load godotenv di main.go
	if serverKey == "" { // Mengecek apakah Server Key kosong / lupa diisi di .env
		return "", "", fmt.Errorf("MIDTRANS_SERVER_KEY belum diisi di .env") // Jika kosong, langsung kembalikan error agar tidak lanjut request
	} // Penutup blok if serverKey kosong

	url := "https://app.sandbox.midtrans.com/snap/v1/transactions" // Alamat endpoint resmi API Snap Midtrans mode Sandbox (simulasi)

	payload := map[string]interface{}{ // Menyiapkan data body yang akan dikirim ke Midtrans dalam bentuk map
		"transaction_details": map[string]interface{}{ // Bagian wajib berisi detail transaksi
			"order_id":     orderID,     // Nomor nota unik buatan server kita (tidak boleh sama dengan transaksi lain)
			"gross_amount": grossAmount, // Total nominal rupiah yang harus dibayar pembeli
		}, // Penutup map transaction_details
		"callbacks": map[string]string{ // Bagian opsional untuk mengatur halaman tujuan setelah user selesai di Midtrans
			"finish": "http://127.0.0.1:8000/akun?status=semua", // URL halaman Laravel tujuan saat pembayaran selesai
		}, // Penutup map callbacks
	} // Penutup map payload

	body, err := json.Marshal(payload) // Mengubah map payload Go menjadi teks JSON ([]byte) agar bisa dibaca API Midtrans
	if err != nil { // Mengecek apakah proses ubah ke JSON gagal
		return "", "", err // Jika gagal, kembalikan error ke controller
	} // Penutup blok if error marshal

	req, err := http.NewRequest("POST", url, bytes.NewBuffer(body)) // Membuat objek HTTP Request dengan method POST, tujuan url, dan isi body JSON
	if err != nil { // Mengecek apakah pembuatan request gagal
		return "", "", err // Jika gagal, kembalikan error
	} // Penutup blok if error NewRequest

	req.Header.Set("Content-Type", "application/json") // Memberi tahu Midtrans bahwa data yang kita kirim berformat JSON
	req.Header.Set("Accept", "application/json")       // Memberi tahu Midtrans bahwa kita ingin balasannya juga berformat JSON

	req.SetBasicAuth(serverKey, "") // Autentikasi resmi Midtrans (Basic Auth): username diisi Server Key, password dibiarkan kosong ""

	client := &http.Client{Timeout: 10 * time.Second} // Membuat HTTP client dengan batas waktu tunggu maksimal 10 detik agar server tidak hang
	resp, err := client.Do(req) // Mengirim HTTP request ke server Midtrans dan menyimpan balasannya ke resp
	if err != nil { // Mengecek apakah terjadi error jaringan / timeout saat menghubungi Midtrans
		return "", "", err // Jika gagal, kembalikan error
	} // Penutup blok if error client.Do
	defer resp.Body.Close() // Menjadwalkan penutupan koneksi body response setelah fungsi selesai agar tidak terjadi kebocoran memori (memory leak)

	var result struct { // Menyiapkan struct penampung untuk membaca balasan JSON dari Midtrans
		Token       string `json:"token"`        // Field token (Snap Token) dari JSON Midtrans
		RedirectURL string `json:"redirect_url"` // Field redirect_url (link halaman pembayaran Midtrans)
	} // Penutup struct result

	if err := json.NewDecoder(resp.Body).Decode(&result); err != nil { // Membaca stream JSON dari resp.Body lalu memasukkannya ke variabel result
		return "", "", err // Jika format JSON balasan gagal dibaca, kembalikan error
	} // Penutup blok if error decode

	if resp.StatusCode >= 400 || result.Token == "" { // Mengecek apakah Midtrans membalas status error (400 ke atas) atau token ternyata kosong
		return "", "", fmt.Errorf("midtrans error status %d", resp.StatusCode) // Jika iya, kembalikan pesan error beserta kode status HTTP dari Midtrans
	} // Penutup blok if status error

	return result.Token, result.RedirectURL, nil // Mengembalikan snap_token, redirect_url, dan nil (tidak ada error) ke pesanancontroller.Create
} // Penutup fungsi RequestMidtransSnap