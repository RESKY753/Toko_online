package config

// Untuk belajar lokal tidak masalah di sini.
// Nanti saat deploy/production, pindahkan ke file .env dan baca pakai os.Getenv("JWT_SECRET").
var JwtKey = []byte("kunci-rahasia-toko-online-ganti-nanti")