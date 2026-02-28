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
      

      hiddenPaymentStatus: [],
      togglePaymentStatus(index) {
        if (!paymentStatusChartInstance) return;
        
        // Sembunyikan/Tampilkan potongan donat
        paymentStatusChartInstance.toggleDataVisibility(index);
        paymentStatusChartInstance.update();
        
        // Simpan status ke array untuk efek coret di HTML
        if (this.hiddenPaymentStatus.includes(index)) {
            this.hiddenPaymentStatus = this.hiddenPaymentStatus.filter(i => i !== index);
        } else {
            this.hiddenPaymentStatus.push(index);
        }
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

      formatDate(waktu) {
        if (!waktu) return '-';
        
        if (String(waktu).includes(',')) {
            return String(waktu).split(',')[0]; 
        }
        
        const date = new Date(waktu);
        if (isNaN(date.getTime())) return waktu; 
        return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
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
          salesChartInstance.options.plugins.legend.labels.boxWidth = window.innerWidth < 768 ? 25 : 40;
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
                  data: initialZeroData, 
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
              events: window.innerWidth <= 768 ? ['click', 'touchstart'] : ['mousemove', 'mouseout', 'click', 'touchstart', 'touchmove'],              
              animation: { duration: 1500, easing: 'easeOutQuart' },
              interaction: {
                mode: 'index',
                intersect: false, // Tooltip responsif saat disentuh
              },
              scales: {
                x: {
                  ticks: {
                    // Font mengecil otomatis HANYA di HP
                    font: function(context) {
                      return { size: window.innerWidth < 768 ? 9 : 12 };
                    }
                  }
                },
                y: {
                  beginAtZero: true,
                  ticks: {
                    font: function(context) {
                      return { size: window.innerWidth < 768 ? 9 : 12 };
                    },
                    callback: function(value) {
                      // KONDISI 1: JIKA DESKTOP / TABLET (Kembali ke format ASLI)
                      if (window.innerWidth >= 768) {
                        return 'Rp ' + value.toLocaleString('id-ID');
                      }
                      
                      // KONDISI 2: JIKA MOBILE (Format Diet Jt / Rb)
                      if (value >= 1000000) {
                        return (value / 1000000) + ' Jt';
                      } else if (value >= 1000) {
                        return (value / 1000) + ' Rb';
                      }
                      return 'Rp ' + value;
                    }
                  }
                }
              },
              plugins: {
                tooltip: {
                  callbacks: {
                    label: function(context) {
                      return context.dataset.label + ': Rp ' + context.raw.toLocaleString('id-ID');
                    }
                  }
                },
                legend: {
                  labels: {
                    boxWidth: window.innerWidth < 768 ? 25 : 40, 
                    font: function(context) {
                      return { size: window.innerWidth < 768 ? 10 : 12 };
                    }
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
          paymentStatusChartInstance.options.plugins.legend.labels.boxWidth = window.innerWidth < 768 ? 16 : 20;
          paymentStatusChartInstance.update();
        } else {
          const paymentCtx = document.getElementById("paymentStatusChart").getContext("2d");
          const initialZeroPie = data.paymentStatus.map(() => 0);

          paymentStatusChartInstance = new Chart(paymentCtx, {
            type: "doughnut",
            data: {
              labels: ["Lunas", "DP", "Belum Bayar"],
              datasets: [{
                data: initialZeroPie, 
                backgroundColor: ["#10B981", "#F59E0B", "#EF4444"],
                hoverOffset: 4
              }],
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
              animation: { duration: 1500, easing: 'easeOutQuart' },
              plugins: {
                legend: { display: false }
              },
              layout: { padding: 0 },
              cutout: '50%'
            }
          });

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

document.addEventListener('click', (e) => {
  document.querySelectorAll('canvas').forEach(canvas => {
      if (!canvas.contains(e.target)) {
          const chart = Chart.getChart(canvas);
          
          if (chart) {
              chart.setActiveElements([]);
              
              if (chart.tooltip) {
                  chart.tooltip.setActiveElements([], {x: 0, y: 0});
              }
              
              chart.update();
          }
      }
  });
});