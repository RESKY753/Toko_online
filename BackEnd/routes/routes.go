package routes

import (
	"github.com/RESKY753/Toko_online/controllers/keranjangcontroller"
	"github.com/RESKY753/Toko_online/controllers/pesanancontroller"
	"github.com/RESKY753/Toko_online/controllers/produkcontroller"
	"github.com/RESKY753/Toko_online/controllers/usercontroller"
	"github.com/gin-gonic/gin"
)

func SetupRoutes(r *gin.Engine){

	r.GET("/api/users", usercontroller.Index)
	r.POST("/api/users", usercontroller.Create)
	r.GET("/api/users/:id", usercontroller.Edit)
	r.PUT("/api/users/:id", usercontroller.Update)
	r.DELETE("/api/users/:id", usercontroller.Delete)

	//==============================produk============================

	r.GET("api/produks", produkcontroller.Index)
	r.POST("api/produks", produkcontroller.Create)
	r.GET("api/produks/:id", produkcontroller.Edit)
	r.PUT("api/produks/:id", produkcontroller.Update)
	r.DELETE("api/produks/:id", produkcontroller.Delete)

	//=============================keranjang===========================

	r.GET("api/keranjangs", keranjangcontroller.Index)
	r.POST("api/keranjangs", keranjangcontroller.Create)
	r.PUT("api/keranjangs", keranjangcontroller.Update)
	r.DELETE("api/keranjangs", keranjangcontroller.Delete)

	//==============================pesanan===========================

	r.GET("api/pesanans", pesanancontroller.Index)
	r.POST("api/pesanans", pesanancontroller.Create)
	r.PUT("api/pesanans", pesanancontroller.Update)
}