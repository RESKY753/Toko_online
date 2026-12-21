package middlewares

import (
	"fmt"
	"net/http"
	"strings"

	"github.com/RESKY753/Toko_online/config"
	"github.com/gin-gonic/gin"
	"github.com/golang-jwt/jwt/v5"
)

func AuthMiddleware() gin.HandlerFunc {
	return func(c *gin.Context) {
		// 1. Baca header Authorization (format wajib: "Bearer <token>")
		authHeader := c.GetHeader("Authorization")
		if authHeader == "" || !strings.HasPrefix(authHeader, "Bearer ") {
			c.AbortWithStatusJSON(http.StatusUnauthorized, gin.H{"message": "Silakan login terlebih dahulu"})
			return
		}

		// 2. Ambil tokennya saja (buang kata "Bearer ")
		tokenString := strings.TrimPrefix(authHeader, "Bearer ")

		// 3. Parse & verifikasi keaslian tanda tangan token
		token, err := jwt.Parse(tokenString, func(token *jwt.Token) (any, error) {
			if _, ok := token.Method.(*jwt.SigningMethodHMAC); !ok {
				return nil, fmt.Errorf("metode signing tidak valid: %v", token.Header["alg"])
			}
			return config.JwtKey, nil
		})

		if err != nil || !token.Valid {
			c.AbortWithStatusJSON(http.StatusUnauthorized, gin.H{"message": "Sesi tidak valid atau sudah kedaluwarsa"})
			return
		}

		// 4. Baca user_id & role dari dalam token
		claims, ok := token.Claims.(jwt.MapClaims)
		if !ok {
			c.AbortWithStatusJSON(http.StatusUnauthorized, gin.H{"message": "Data token tidak valid"})
			return
		}

		// Di MapClaims, angka JSON selalu bertipe float64
		userIDFloat, ok := claims["user_id"].(float64)
		if !ok {
			c.AbortWithStatusJSON(http.StatusUnauthorized, gin.H{"message": "user_id tidak ditemukan di token"})
			return
		}

		role, _ := claims["role"].(string)

		// 5. Titipkan ke Context Gin supaya bisa diambil di controller tujuan
		c.Set("user_id", int64(userIDFloat))
		c.Set("role", role)

		// 6. Lolos! Lanjutkan ke controller
		c.Next()
	}
}