document.addEventListener("alpine:init", () => {
    Alpine.data("reports", () => {
        // --- 1. VARIABEL GLOBALS (Di luar return agar tidak reaktif & lebih stabil) ---
        let dailyChartInstance = null;
        let categoryChartInstance = null;

        return {
            // --- 2. STATE ---
            activeTab: 'summary',
            startDate: (() => {
                const now = new Date();
                return new Date(now.getFullYear(), now.getMonth(), 1).toLocaleDateString('en-CA');
            })(),
            endDate: new Date().toLocaleDateString('en-CA'),
            
            // Array untuk menyimpan index dataset yang sedang disembunyikan
            hiddenDatasets: [], 

            data: {
                summary: { omset: 0, cash_in: 0, piutang: 0, total_trx: 0 },
                charts: { daily: [], categories: [] },
                tables: { top_clients: [], top_products: [], unpaid_list: [] }
            },

            get tabIndex() {
                if (this.activeTab === 'summary') return 0;
                if (this.activeTab === 'market') return 1;
                if (this.activeTab === 'finance') return 2;
                return 0;
            },

            // --- 3. INIT ---
            async init() {
                await this.fetchData();
                
                // Watcher Tab
                this.$watch('activeTab', (val) => {
                    if (val === 'summary') {
                        // FIX ANIMASI: Tunggu 500ms (0.5 detik) sampai tab terbuka sempurna
                        setTimeout(() => {
                            window.requestAnimationFrame(() => {
                                this.renderDailyChart();
                                this.renderCategoryChart();
                            });
                        }, 100); 
                    }
                });
            },

            async fetchData() {
                try {
                    const params = new URLSearchParams({
                        start_date: this.startDate,
                        end_date: this.endDate
                    });
                    
                    const res = await fetch(`/admin/laporan/data?${params.toString()}`);
                    if (!res.ok) throw new Error("Network response was not ok");
                    
                    const json = await res.json();
                    this.data = json;

                    // Render awal jika di tab summary
                    if (this.activeTab === 'summary') {
                        // Gunakan requestAnimationFrame agar browser siap menggambar
                        window.requestAnimationFrame(() => {
                            this.renderDailyChart();
                            this.renderCategoryChart();
                        });
                    }

                } catch (err) {
                    console.error("Gagal ambil data laporan:", err);
                }
            },

            // --- 4. UTILS ---
            exportData(type) {
                const url = `/admin/laporan/export?type=${type}&start=${this.startDate}&end=${this.endDate}`;
                window.open(url, '_blank');
            },

            formatRupiah(val) {
                return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(val || 0);
            },
            
            formatDate(dateStr) {
                const options = { day: 'numeric', month: 'short', year: 'numeric' };
                return new Date(dateStr).toLocaleDateString('id-ID', options);
            },
            
            getChartColor(index) {
                const colors = ['#4f46e5', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899'];
                return colors[index % colors.length];
            },

            // --- 5. LOGIC CHART & LEGEND ---

            // Fungsi Toggle Legend (Omset/Profit)
            toggleDataset(index) {
                // Pastikan chart sudah ada
                if (!dailyChartInstance) return;

                const isVisible = dailyChartInstance.isDatasetVisible(index);
                
                // Toggle visibility di Chart.js
                dailyChartInstance.setDatasetVisibility(index, !isVisible);
                dailyChartInstance.update(); // Update tampilan

                // Update state UI (agar tombol jadi abu-abu/coret)
                // Kita gunakan teknik reassign array agar Alpine mendeteksi perubahan
                if (isVisible) {
                    this.hiddenDatasets = [...this.hiddenDatasets, index];
                } else {
                    this.hiddenDatasets = this.hiddenDatasets.filter(i => i !== index);
                }
            },

            // Cek status hidden untuk class HTML
            isDatasetHidden(index) {
                return this.hiddenDatasets.includes(index);
            },

            renderDailyChart() {
                const ctx = document.getElementById('dailyTrendChart');
                
                // Safety check: jika element tidak ada (mungkin user pindah tab cepat2), stop.
                if (!ctx) return; 

                // Reset status hidden UI
                this.hiddenDatasets = [];

                // Hancurkan chart lama agar tidak tumpang tindih
                if (dailyChartInstance) {
                    dailyChartInstance.destroy();
                    dailyChartInstance = null;
                }

                // Siapkan data
                const labels = this.data.charts.daily ? this.data.charts.daily.map(d => {
                    const date = new Date(d.date);
                    return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'short' });
                }) : [];
                
                const revenueData = this.data.charts.daily ? this.data.charts.daily.map(d => d.revenue) : [];
                const profitData = this.data.charts.daily ? this.data.charts.daily.map(d => d.profit) : [];

                // Render Chart Baru
                dailyChartInstance = new Chart(ctx.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: 'Omset (Kotor)',
                                data: revenueData,
                                borderColor: '#6366f1', 
                                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                                borderWidth: 2.5,
                                tension: 0.4, 
                                fill: true,
                                pointRadius: 0,
                                pointHoverRadius: 6,
                                pointBackgroundColor: '#6366f1',
                                order: 2,
                                animation: {
                                    y: {
                                        duration: 1000
                                    }
                                }
                            },
                            {
                                label: 'Profit (Bersih)',
                                data: profitData,
                                borderColor: '#10b981', 
                                backgroundColor: 'rgba(16, 185, 129, 0.15)',
                                borderWidth: 2.5,
                                tension: 0.4, 
                                fill: true,
                                pointRadius: 0,
                                pointHoverRadius: 6,
                                pointBackgroundColor: '#10b981',
                                order: 1,
                                animation: {
                                    y: {
                                        duration: 1000
                                    }
                                }
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        // Config Animasi Global
                        animation: {
                            duration: 2000,
                            easing: 'easeOutQuart'
                        },
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: { display: false }, // Legend bawaan MATI
                            tooltip: {
                                backgroundColor: 'rgba(255, 255, 255, 0.95)',
                                titleColor: '#1f2937',
                                bodyColor: '#4b5563',
                                borderColor: '#e5e7eb',
                                borderWidth: 1,
                                padding: 10,
                                boxPadding: 6,
                                usePointStyle: true,
                                callbacks: {
                                    label: (context) => {
                                        let label = context.dataset.label || '';
                                        if (label) label += ': ';
                                        if (context.parsed.y !== null) label += this.formatRupiah(context.parsed.y);
                                        return label;
                                    }
                                }
                            }
                        },
                        layout: { padding: 0 },
                        scales: {
                            x: {
                                offset: false,
                                grid: { display: false, drawBorder: false },
                                ticks: { maxRotation: 0, autoSkip: true, maxTicksLimit: 8, align: 'inner', font: { size: 11 }, color: '#9ca3af' }
                            },
                            y: {
                                beginAtZero: true,
                                border: { display: false },
                                grid: { color: '#f3f4f6', drawBorder: false },
                                ticks: {
                                    padding: 10,
                                    color: '#9ca3af',
                                    font: { size: 11 },
                                    callback: (val) => {
                                        if(val >= 1000000) return (val/1000000) + 'jt';
                                        if(val >= 1000) return (val/1000) + 'rb';
                                        return val;
                                    }
                                }
                            }
                        }
                    }
                });
            },

            // --- RENDER DONUT CHART (Tidak Berubah Banyak) ---
            renderCategoryChart() {
                const ctx = document.getElementById('categoryChart');
                if (!ctx) return;

                if (categoryChartInstance) {
                    categoryChartInstance.destroy();
                }

                if (!this.data.charts.categories || this.data.charts.categories.length === 0) return;

                const labels = this.data.charts.categories.map(c => c.category_name || 'Tanpa Kategori');
                const values = this.data.charts.categories.map(c => c.total_sales);
                const bgColors = labels.map((_, i) => this.getChartColor(i));

                categoryChartInstance = new Chart(ctx.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: values,
                            backgroundColor: bgColors,
                            borderWidth: 0,
                            hoverOffset: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: { 
                            duration: 1500,
                            animateScale: true,
                            animateRotate: true 
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: (context) => ' ' + this.formatRupiah(context.raw)
                                }
                            }
                        },
                        cutout: '70%',
                    }
                });
            }
        }
    });
});