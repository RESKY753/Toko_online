package helpers

import (
	"bytes"
	"encoding/json"
	"fmt"
	"net/http"
	"os"
	"time"
)

// RequestMidtransSnap bertugas menghubungi server Midtrans Sandbox
// untuk meminta Snap Token & Redirect URL (link halaman pembayaran).
func RequestMidtransSnap(orderID string, grossAmount int64) (string, string, error) {
	// Ambil Server Key rahasia dari file .env (yang sudah di-load godotenv di main.go)
	serverKey := os.Getenv("MIDTRANS_SERVER_KEY")
	if serverKey == "" {
		return "", "", fmt.Errorf("MIDTRANS_SERVER_KEY belum diisi di .env")
	}

	// Alamat resmi API Midtrans Sandbox (uang simulasi/gratis)
	url := "https://app.sandbox.midtrans.com/snap/v1/transactions"

	// Isi data minimal yang wajib dikirim ke Midtrans
	payload := map[string]interface{}{
		"transaction_details": map[string]interface{}{
			"order_id":     orderID,     // Nomor nota unik buatan server kita
			"gross_amount": grossAmount, // Total rupiah yang harus dibayar pembeli
		},
	}

	// Ubah data map Go menjadi teks JSON agar bisa dibaca API Midtrans
	body, err := json.Marshal(payload)
	if err != nil {
		return "", "", err
	}

	// Bungkus JSON ke dalam HTTP Request dengan method POST
	req, err := http.NewRequest("POST", url, bytes.NewBuffer(body))
	if err != nil {
		return "", "", err
	}

	// Beri tahu Midtrans bahwa kita mengirim dan menerima data berformat JSON
	req.Header.Set("Content-Type", "application/json")
	req.Header.Set("Accept", "application/json")

	// Basic Auth resmi Midtrans: username = Server Key, password = string kosong ""
	req.SetBasicAuth(serverKey, "")

	// Kirim request ke server Midtrans dengan batas tunggu maksimal 10 detik
	client := &http.Client{Timeout: 10 * time.Second}
	resp, err := client.Do(req)
	if err != nil {
		return "", "", err
	}
	// Wajib ditutup setelah selesai agar tidak terjadi kebocoran memori (memory leak)
	defer resp.Body.Close()

	// Wadah untuk menangkap balasan JSON dari Midtrans
	var result struct {
		Token       string `json:"token"`        // Snap Token (untuk popup Snap JS jika nanti dipakai)
		RedirectURL string `json:"redirect_url"` // Link halaman pembayaran resmi Midtrans
	}

	// Ubah balasan JSON dari Midtrans ke struct result di atas
	if err := json.NewDecoder(resp.Body).Decode(&result); err != nil {
		return "", "", err
	}

	// Cek jika Midtrans membalas error (status >= 400) atau token kosong
	if resp.StatusCode >= 400 || result.Token == "" {
		return "", "", fmt.Errorf("midtrans error status %d", resp.StatusCode)
	}

	// Kembalikan token dan redirect_url ke pemanggil (controller)
	return result.Token, result.RedirectURL, nil
}