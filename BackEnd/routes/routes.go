package routes

import (
authcontroller "github.com/RESKY753/Toko_online/controllers"
"github.com/RESKY753/Toko_online/controllers/keranjangcontroller"
"github.com/RESKY753/Toko_online/controllers/pesanancontroller"
"github.com/RESKY753/Toko_online/controllers/produkcontroller"
"github.com/RESKY753/Toko_online/controllers/usercontroller"
"github.com/RESKY753/Toko_online/middlewares"
"github.com/gin-gonic/gin"
)

func SetupRoutes(r *gin.Engine) {
// Bebas diakses tanpa login
r.POST("/api/register", authcontroller.Register)
r.POST("/api/login", authcontroller.Login)
r.GET("/api/produks", produkcontroller.Index)
r.GET("/api/produks/:id", produkcontroller.Edit) // opsional: detail produk bisa dilihat sebelum login
// Membuka akses URL /uploads/... ke folder ./uploads di dalam folder BackEnd
r.Static("/uploads", "./uploads")
r.POST("/payment/webhook", pesanancontroller.MidtransWebhook)

// Wajib login (harus kirim header Authorization: Bearer <token>)
    auth := r.Group("/api")
    auth.Use(middlewares.AuthMiddleware())

    //==============================users==============================
    auth.GET("/users", usercontroller.Index)
    auth.POST("/users", usercontroller.Create)
    auth.GET("/users/:id", usercontroller.Edit)
    auth.GET("/usersbyid", usercontroller.IndexById)
    // Update profil & alamat (pakai PUT atau PATCH)
    auth.PUT("/users", usercontroller.Update)

    // Ganti password (path dibedakan agar tidak bentrok)
    auth.PUT("/users/password", usercontroller.UpdatePassword)
    auth.DELETE("/users/:id", usercontroller.Delete)

    //==============================produk=============================
    auth.POST("/produks", produkcontroller.Create)
    auth.PUT("/produks/:id", produkcontroller.Update)
    auth.PUT("/produks/:id/status", produkcontroller.SoftDelete)
    auth.PUT("/produks/:id/pulihkan", produkcontroller.Pulihkan)
    auth.GET("/produks/arsip", produkcontroller.Arsip)

    //=============================keranjang===========================
    auth.GET("/keranjangs", keranjangcontroller.Index)
    auth.POST("/keranjangs", keranjangcontroller.Create)
    auth.PUT("/keranjangs", keranjangcontroller.Update)
    auth.DELETE("/keranjangs", keranjangcontroller.Delete)
    // Pastikan route /count ditaruh di dalam grup yang sudah pakai middleware JWT
    auth.GET("/count", keranjangcontroller.Count)

    //==============================pesanan============================
    auth.GET("/pesanans", pesanancontroller.Index)
    auth.POST("/pesanans", pesanancontroller.Create)
    auth.PUT("/pesanans", pesanancontroller.Update)
    auth.GET("/pesanans/:order_id", pesanancontroller.Show)
    auth.PUT("/pesanans/:order_id/status", pesanancontroller.UpdateStatusPesanan) // Daftarkan endpoint PUT dengan parameter :order_id di dalam grup auth (wajib JWT)
    }
