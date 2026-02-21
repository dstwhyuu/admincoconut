document.addEventListener("alpine:init", () => {
  Alpine.data("dashboard", () => {
    // Variabel chart di luar return agar aman dari bentrok Alpine
    let salesChartInstance = null;
    let paymentStatusChartInstance = null;

    return {
      loaded: false,
      autoRefresh: true,
      _autoRefreshTimer: null,
      data: {
        todaySales: 0,
        todayOrders: 0,
        activeOrders: 0,
        totalPiutang: 0,
        labels: [],
        totals: [],
        paymentStatus: [0, 0, 0],
        topProducts: [],
        recentTransactions: [],
      },
      
      async init() {
        try {
          await this.fetchDataAndRender();
          this.loaded = true;
          if (this.autoRefresh) this.startAuto();
        } catch (err) {
          console.error("Gagal memuat data dashboard:", err);
        }
      },

      async fetchDataAndRender() {
        try {
          const res = await fetch(API_DASHBOARD_URL);
          if (!res.ok) throw new Error("Gagal mengambil data dari server");
          
          const json = await res.json();

          this.data = {
            todaySales: json.todaySales ?? 0,
            todayOrders: json.todayOrders ?? 0,
            activeOrders: json.activeOrders ?? 0,
            totalPiutang: json.totalPiutang ?? 0,
            labels: json.labels ?? [],
            totals: json.totals ?? [],
            paymentStatus: json.paymentStatus ?? [0, 0, 0],
            topProducts: json.topProducts ?? [],
            recentTransactions: json.recentTransactions ?? [],
          };

          this.renderCharts();
        } catch (err) {
          console.error("Gagal memuat data dashboard:", err);
        }
      },

      formatRupiah(v) {
        return "Rp " + parseFloat(v ?? 0).toLocaleString("id-ID");
      },

      renderCharts() {
        // Tunggu canvas tersedia di HTML
        if (!document.getElementById('salesChart') || !document.getElementById('paymentStatusChart')) {
          setTimeout(() => this.renderCharts(), 100);
          return;
        }

        const data = this.data;

        // ==========================================
        // 1. GRAFIK TREN (Bar + Line)
        // ==========================================
        if (salesChartInstance) {
          // Update halus jika auto-refresh berjalan (tanpa reset agar tidak kedip)
          salesChartInstance.data.labels = data.labels;
          salesChartInstance.data.datasets[0].data = data.totals;
          salesChartInstance.data.datasets[1].data = data.totals;
          salesChartInstance.update();
        } else {
          const salesCtx = document.getElementById("salesChart").getContext("2d");
          
          // TRIK SAKTI 1: Isi chart dengan array 0 terlebih dahulu
          const initialZeroData = data.totals.map(() => 0);

          salesChartInstance = new Chart(salesCtx, {
            type: "bar",
            data: {
              labels: data.labels,
              datasets: [
                {
                  type: "bar",
                  label: "Omset (Rp)",
                  data: initialZeroData, // Pake data 0 dulu
                  backgroundColor: "rgba(99,102,241,0.3)",
                  borderColor: "rgba(99,102,241,1)",
                  borderWidth: 1,
                  borderRadius: 4,
                },
                {
                  type: "line",
                  label: "Garis Tren",
                  data: initialZeroData, // Pake data 0 dulu
                  borderColor: "rgba(16, 185, 129, 1)",
                  backgroundColor: "rgba(16, 185, 129, 0.1)",
                  borderWidth: 2,
                  tension: 0.3,
                  pointRadius: 4,
                },
              ],
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
              animation: { duration: 1500, easing: 'easeOutQuart' },
              scales: {
                y: {
                  beginAtZero: true,
                  ticks: {
                    callback: function(value) { return 'Rp ' + value.toLocaleString('id-ID'); }
                  }
                }
              }
            },
          });

          setTimeout(() => {
            if (salesChartInstance) {
              salesChartInstance.data.datasets[0].data = data.totals;
              salesChartInstance.data.datasets[1].data = data.totals;
              salesChartInstance.update();
            }
          }, 50);
        }

        // ==========================================
        // 2. GRAFIK STATUS PEMBAYARAN (Doughnut)
        // ==========================================
        if (paymentStatusChartInstance) {
          paymentStatusChartInstance.data.datasets[0].data = data.paymentStatus;
          paymentStatusChartInstance.update();
        } else {
          const paymentCtx = document.getElementById("paymentStatusChart").getContext("2d");
          const initialZeroPie = data.paymentStatus.map(() => 0);

          paymentStatusChartInstance = new Chart(paymentCtx, {
            type: "doughnut",
            data: {
              labels: ["Lunas", "DP", "Belum Bayar"],
              datasets: [{
                data: initialZeroPie, // Pake data 0 dulu
                backgroundColor: ["#10B981", "#F59E0B", "#EF4444"],
                hoverOffset: 4
              }],
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
              animation: { duration: 1500, easing: 'easeOutQuart' },
              plugins: {
                legend: {
                  position: 'bottom',
                  labels: { boxWidth: 20, padding: 15, font: { size: 12 } }
                }
              },
              layout: { padding: { bottom: 10 } },
            },
          });

          // Suntik data aslinya dengan jeda yang sama
          setTimeout(() => {
            if (paymentStatusChartInstance) {
              paymentStatusChartInstance.data.datasets[0].data = data.paymentStatus;
              paymentStatusChartInstance.update();
            }
          }, 150);
        }
      },

      startAuto() {
        if (this._autoRefreshTimer) clearInterval(this._autoRefreshTimer);
        this._autoRefreshTimer = setInterval(() => {
          this.fetchDataAndRender();
        }, 30000); 
      },
      
      destroy() {
        if (this._autoRefreshTimer) {
          clearInterval(this._autoRefreshTimer);
          this._autoRefreshTimer = null;
        }
        if (salesChartInstance) {
          salesChartInstance.destroy();
          salesChartInstance = null;
        }
        if (paymentStatusChartInstance) {
          paymentStatusChartInstance.destroy();
          paymentStatusChartInstance = null;
        }
      },
    };
  });
});