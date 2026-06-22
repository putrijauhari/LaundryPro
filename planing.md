{
  "project": {
    "name": "Laundry Management System",
    "version": "1.0",
    "technology": {
      "frontend": [
        "HTML5",
        "CSS3",
        "JavaScript",
        "Bootstrap 5"
      ],
      "backend": "PHP Native",
      "database": "MySQL",
      "payment_gateway": "Midtrans",
      "web_server": "Apache"
    }
  },
  "modules": {
    "authentication": {
      "description": "Manajemen login dan hak akses",
      "features": [
        "Login",
        "Logout",
        "Session Management",
        "Role Based Access Control",
        "Forgot Password"
      ],
      "roles": [
        "Admin",
        "User"
      ]
    },
    "admin": {
      "description": "Dashboard pengelolaan laundry",
      "pages": [
        {
          "name": "Dashboard",
          "features": [
            "Total Pelanggan",
            "Total Transaksi",
            "Pendapatan Hari Ini",
            "Pesanan Aktif",
            "Grafik Pendapatan"
          ]
        },
        {
          "name": "Manajemen Pelanggan",
          "features": [
            "Tambah Pelanggan",
            "Edit Pelanggan",
            "Hapus Pelanggan",
            "Cari Pelanggan"
          ]
        },
        {
          "name": "Manajemen Paket Laundry",
          "features": [
            "Tambah Paket",
            "Edit Paket",
            "Hapus Paket",
            "Atur Harga"
          ]
        },
        {
          "name": "Manajemen Pesanan",
          "features": [
            "Tambah Pesanan",
            "Update Status",
            "Cetak Nota",
            "Riwayat Pesanan"
          ]
        },
        {
          "name": "Pembayaran",
          "features": [
            "Verifikasi Pembayaran",
            "Riwayat Pembayaran",
            "Refund Management"
          ]
        },
        {
          "name": "Laporan",
          "features": [
            "Laporan Harian",
            "Laporan Bulanan",
            "Laporan Tahunan",
            "Export PDF",
            "Export Excel"
          ]
        },
        {
          "name": "Pengaturan",
          "features": [
            "Profil Laundry",
            "Konfigurasi Payment Gateway",
            "Pengaturan Sistem"
          ]
        }
      ]
    },
    "user": {
      "description": "Dashboard pelanggan",
      "pages": [
        {
          "name": "Dashboard",
          "features": [
            "Status Pesanan",
            "Total Transaksi",
            "Riwayat Pesanan"
          ]
        },
        {
          "name": "Buat Pesanan",
          "features": [
            "Pilih Paket",
            "Input Berat",
            "Estimasi Harga",
            "Kirim Pesanan"
          ]
        },
        {
          "name": "Tracking Laundry",
          "features": [
            "Menunggu",
            "Diproses",
            "Dicuci",
            "Disetrika",
            "Siap Diambil",
            "Selesai"
          ]
        },
        {
          "name": "Pembayaran",
          "features": [
            "Bayar Online",
            "Lihat Status Pembayaran",
            "Unduh Invoice"
          ]
        },
        {
          "name": "Profil",
          "features": [
            "Edit Profil",
            "Ubah Password"
          ]
        }
      ]
    }
  },
  "paymentGateway": {
    "provider": "Midtrans",
    "paymentMethods": [
      "QRIS",
      "Transfer Bank",
      "E-Wallet",
      "Virtual Account",
      "Kartu Kredit"
    ],
    "features": [
      "Generate Payment Token",
      "Payment Notification",
      "Payment Status Update",
      "Transaction History"
    ]
  },
  "database": {
    "tables": [
      {
        "name": "users",
        "fields": [
          "id",
          "name",
          "email",
          "phone",
          "password",
          "role",
          "created_at"
        ]
      },
      {
        "name": "laundry_packages",
        "fields": [
          "id",
          "package_name",
          "price_per_kg",
          "description"
        ]
      },
      {
        "name": "orders",
        "fields": [
          "id",
          "user_id",
          "package_id",
          "weight",
          "total_price",
          "status",
          "created_at"
        ]
      },
      {
        "name": "payments",
        "fields": [
          "id",
          "order_id",
          "transaction_id",
          "payment_method",
          "amount",
          "payment_status",
          "payment_date"
        ]
      },
      {
        "name": "settings",
        "fields": [
          "id",
          "app_name",
          "address",
          "phone",
          "logo"
        ]
      }
    ]
  },
  "uiDesign": {
    "follow": "desain.md",
    "theme": "Modern Dashboard",
    "components": [
      "Sidebar Navigation",
      "Top Navbar",
      "Statistics Cards",
      "Responsive Tables",
      "Modal Forms",
      "Toast Notifications",
      "Chart Dashboard"
    ],
    "responsive": true
  },
  "folderStructure": {
    "root": {
      "assets": [
        "css",
        "js",
        "images"
      ],
      "config": [
        "database.php",
        "midtrans.php"
      ],
      "controllers": [
        "AuthController.php",
        "OrderController.php",
        "PaymentController.php",
        "UserController.php"
      ],
      "models": [
        "User.php",
        "Order.php",
        "Payment.php"
      ],
      "views": [
        "auth",
        "admin",
        "user",
        "layouts"
      ],
      "middleware": [
        "AuthMiddleware.php"
      ],
      "index.php"
    }
  },
  "developmentPhases": [
    {
      "phase": 1,
      "name": "Analisis Kebutuhan",
      "duration": "1 minggu"
    },
    {
      "phase": 2,
      "name": "Perancangan Database",
      "duration": "3 hari"
    },
    {
      "phase": 3,
      "name": "Pembuatan Authentication",
      "duration": "4 hari"
    },
    {
      "phase": 4,
      "name": "Pembuatan Dashboard Admin",
      "duration": "1 minggu"
    },
    {
      "phase": 5,
      "name": "Pembuatan Dashboard User",
      "duration": "5 hari"
    },
    {
      "phase": 6,
      "name": "Integrasi Payment Gateway",
      "duration": "4 hari"
    },
    {
      "phase": 7,
      "name": "Testing dan Bug Fixing",
      "duration": "1 minggu"
    },
    {
      "phase": 8,
      "name": "Deployment",
      "duration": "2 hari"
    }
  ]
}