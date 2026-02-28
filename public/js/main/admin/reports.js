document.addEventListener("alpine:init", () => {
    Alpine.data("reports", () => {
        // --- 1. VARIABEL GLOBALS ---
        let dailyChartInstance = null;
        let clientTypeChartInstance = null;        
        let profitTypeChartInstance = null;
        let profitTrendChartInstance = null;

        return {
            // --- 2. STATE ---
            activeTab: 'summary',
            startDate: (() => {
                const now = new Date();
                return new Date(now.getFullYear(), now.getMonth(), 1).toLocaleDateString('en-CA');
            })(),
            endDate: new Date().toLocaleDateString('en-CA'),
            
            hiddenDatasets: [], 
            hiddenClientTypes: [],
            tabIndex: 0,

            // --- PERBAIKAN DISINI ---
            // Struktur awal harus sama persis dengan yang dikirim Controller
            // Agar tidak error "undefined" saat render awal
            data: {
                summary: { omset: 0, cash_in: 0, piutang: 0, total_trx: 0, profit: 0 },
                charts: { daily: [], client_types: [], profit_by_category: [], profit_trend_type: [] },
                
                // Tables disesuaikan dengan Controller baru
                tables: { 
                    top_customers: [],      // Ganti top_clients jadi ini
                    lost_customers: [],     // Tambahan baru
                    product_performance: [] 
                },
                
                // Stats WAJIB ADA karena View mengakses data.stats.crm
                stats: {
                    crm: {
                        sultan: null,
                        loyal: null,
                        avg_basket: 0
                    }
                }
            },

            get tabIndex() {
                if (this.activeTab === 'summary') return 0;
                if (this.activeTab === 'profit') return 1; 
                if (this.activeTab === 'customers') return 2; // Ganti 'finance' jadi 'customers'
                return 0;
            },

            // --- 3. INIT ---
            async init() {
                // Panggil data dulu
                await this.fetchData();

                // Watcher untuk animasi Tab
                this.$watch('activeTab', (value) => {
                    if (value === 'summary')   this.tabIndex = 0;
                    if (value === 'profit')    this.tabIndex = 1;
                    if (value === 'customers') this.tabIndex = 2;
                });
                
                // Watcher untuk Render Chart saat pindah Tab
                this.$watch('activeTab', (val) => {
                    if (val === 'summary') {
                        setTimeout(() => {
                            window.requestAnimationFrame(() => {
                                this.renderDailyChart();
                                this.renderClientTypeChart();                            
                            });
                        }, 50);
                    }
                    if (val === 'profit') {
                        setTimeout(() => {
                            window.requestAnimationFrame(() => {
                                this.renderProfitTrendChart();
                            });
                        }, 50);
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
                    this.data = json; // Data dari controller menimpa data default

                    // Render ulang chart setelah data masuk (jika di tab yg sesuai)
                    if (this.activeTab === 'summary') {
                        setTimeout(() => {
                            this.renderDailyChart();
                            this.renderClientTypeChart();                        
                        }, 50);
                    } else if (this.activeTab === 'profit') {
                        setTimeout(() => {
                            this.renderProfitTrendChart();
                        }, 100);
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
                if(!dateStr) return '-';
                const options = { day: 'numeric', month: 'short', year: 'numeric' };
                return new Date(dateStr).toLocaleDateString('id-ID', options);
            },
            
            getChartColor(index) {
                const colors = ['#4f46e5', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899'];
                return colors[index % colors.length];
            },

            // --- 5. LOGIC CHART SUMMARY ---
            toggleDataset(index) {
                if (!dailyChartInstance) return;
                const isVisible = dailyChartInstance.isDatasetVisible(index);
                dailyChartInstance.setDatasetVisibility(index, !isVisible);
                dailyChartInstance.update(); 
                if (isVisible) {
                    this.hiddenDatasets = [...this.hiddenDatasets, index];
                } else {
                    this.hiddenDatasets = this.hiddenDatasets.filter(i => i !== index);
                }
            },

            isDatasetHidden(index) {
                return this.hiddenDatasets.includes(index);
            },

            renderDailyChart() {
                const ctx = document.getElementById('dailyTrendChart');
                if (!ctx) return; 

                this.hiddenDatasets = [];
                if (dailyChartInstance) { dailyChartInstance.destroy(); dailyChartInstance = null; }

                let labels = this.data.charts.daily ? this.data.charts.daily.map(d => {
                    const date = new Date(d.date);
                    return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'short' });
                }) : [];
                
                let revenueData = this.data.charts.daily ? this.data.charts.daily.map(d => d.revenue) : [];
                let profitData = this.data.charts.daily ? this.data.charts.daily.map(d => d.profit) : [];

                if (labels.length === 0) {
                    labels = ['Tgl 1', 'Tgl 5', 'Tgl 10', 'Tgl 15', 'Tgl 20', 'Tgl 25', 'Tgl 30']; 
                    revenueData = [null, null, null, null, null, null, null];
                    profitData = [null, null, null, null, null, null, null];
                }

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
                                order: 2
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
                                order: 1
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false, 
                        events: window.innerWidth <= 768 ? ['click', 'touchstart'] : ['mousemove', 'mouseout', 'click', 'touchstart', 'touchmove'],                        animation: { duration: 1500, easing: 'easeOutQuart' },
                        interaction: { mode: 'index', intersect: false },
                        layout: { padding: 0 },
                        plugins: { 
                            legend: { display: false }, 
                            tooltip: {
                                backgroundColor: 'rgba(255, 255, 255, 0.95)',
                                titleColor: '#1f2937', bodyColor: '#4b5563', borderColor: '#e5e7eb', borderWidth: 1, 
                                padding: 10, usePointStyle: true,
                                callbacks: {
                                    label: (context) => ' ' + context.dataset.label + ': ' + this.formatRupiah(context.parsed.y)
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false, drawBorder: false },
                                ticks: { maxRotation: 0, autoSkip: true, maxTicksLimit: 7, align: 'center', font: { size: 10 }, color: '#9ca3af', padding: 5 }
                            },
                            y: {
                                beginAtZero: true,
                                suggestedMax: 1000000,
                                border: { display: false },
                                grace: '5%',
                                grid: { color: '#f3f4f6', drawBorder: false, tickLength: 0, lineWidth: 2 },
                                ticks: {
                                    padding: 10, color: '#9ca3af', font: { size: 10 },
                                    stepSize: 100000, 
                                    callback: (val) => {
                                        if(val === 0) return '0';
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

            toggleClientType(index) {
                // NAMA INSTANCE SUDAH BERSIH
                const chart = clientTypeChartInstance; 
                if (chart) {
                    chart.toggleDataVisibility(index); 
                    chart.update();
                    if (this.hiddenClientTypes.includes(index)) {
                        this.hiddenClientTypes = this.hiddenClientTypes.filter(i => i !== index);
                    } else {
                        this.hiddenClientTypes.push(index);
                    }
                }
            },

            // NAMA FUNGSI SUDAH BERSIH
            renderClientTypeChart() { 
                const ctx = document.getElementById('clientTypeChart'); 
                if (!ctx) return;

                if (clientTypeChartInstance) clientTypeChartInstance.destroy();

                if (!this.data.charts.client_types || this.data.charts.client_types.length === 0) return;

                const labels = this.data.charts.client_types.map(c => c.type_name || 'Tanpa Tipe');
                // PAKSA JADI ANGKA
                const values = this.data.charts.client_types.map(c => Number(c.total_omset) || 0);
                const bgColors = this.data.charts.client_types.map((_, i) => this.getChartColor(i));
                this.hiddenClientTypes = [];

                clientTypeChartInstance = new Chart(ctx.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: labels,
                        datasets: [{ data: values, backgroundColor: bgColors, borderWidth: 0, hoverOffset: 8 }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        animation: { duration: 1500, animateScale: true, animateRotate: true },
                        layout: { padding: { top: 10, bottom: 10, left: 0, right: 0 } },
                        plugins: {
                            legend: { display: false },
                            tooltip: { callbacks: { label: (context) => ' ' + this.formatRupiah(context.raw) } }
                        },
                        cutout: '50%',
                    }
                });
            },

            renderProfitTrendChart() {
                const ctx = document.getElementById('chartProfitTrend');
                if (!ctx) return;
                
                if (profitTrendChartInstance) {
                    profitTrendChartInstance.destroy();
                    profitTrendChartInstance = null;
                }

                const rawData = this.data.charts.profit_trend_type || [];
                const labels = [];
                const eventData = [];
                const regularData = [];
                const endDateObj = new Date(this.endDate);
                
                for (let i = 6; i >= 0; i--) {
                    const d = new Date(endDateObj);
                    d.setDate(d.getDate() - i);
                    
                    const year = d.getFullYear();
                    const month = String(d.getMonth() + 1).padStart(2, '0');
                    const day = String(d.getDate()).padStart(2, '0');
                    const dateKey = `${year}-${month}-${day}`; 
                    
                    const labelShow = d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short' });
                    labels.push(labelShow);

                    const foundEvent = rawData.find(item => item.date === dateKey && item.order_type === 'event');
                    eventData.push(foundEvent ? Number(foundEvent.total_profit) : 0);

                    const foundRegular = rawData.find(item => 
                        item.date === dateKey && 
                        (item.order_type === 'reguler' || item.order_type === 'regular' || item.order_type === '')
                    );
                    regularData.push(foundRegular ? Number(foundRegular.total_profit) : 0);
                }

                profitTrendChartInstance = new Chart(ctx.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: 'Event',
                                data: eventData,
                                backgroundColor: '#f59e0b',
                                hoverBackgroundColor: '#db9929',
                                borderRadius: 50,
                                barPercentage: 0.6, 
                                categoryPercentage: 0.6 
                            },
                            {
                                label: 'Regular',
                                data: regularData,
                                backgroundColor: '#87dbff',
                                hoverBackgroundColor: '#70bbdb',
                                borderRadius: 50,
                                barPercentage: 0.6, 
                                categoryPercentage: 0.6 
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: { duration: 1500, easing: 'easeOutQuart' },
                        plugins: { 
                            legend: { 
                                position: 'top', 
                                align: 'end',
                                labels: { boxWidth: 8, usePointStyle: true, font: {size: 11} } 
                            },
                            tooltip: {
                                backgroundColor: 'rgba(255, 255, 255, 0.95)',
                                titleColor: '#1f2937', bodyColor: '#4b5563', borderColor: '#e5e7eb', borderWidth: 1, padding: 10,
                                callbacks: { label: (c) => ' ' + c.dataset.label + ': ' + this.formatRupiah(c.raw) }
                            }
                        },
                        scales: { 
                            y: { 
                                beginAtZero: true, border: { display: false }, 
                                grid: { color: '#f3f4f6', drawBorder: false }, 
                                ticks: { callback: (val) => val >= 1000 ? (val/1000) + 'rb' : val, font: {size: 10}, padding: 10 } 
                            }, 
                            x: { 
                                grid: { display: false, drawBorder: false }, 
                                ticks: { font: {size: 10}, color: '#6b7280', autoSkip: false } 
                            } 
                        }
                    }
                });
            }
        }
    });
});

// --- JURUS HILANGKAN TOOLTIP & TITIK CHART SAAT KLIK DILUAR ---
document.addEventListener('click', (e) => {
    // Cari semua kanvas grafik di halaman ini
    document.querySelectorAll('canvas').forEach(canvas => {
        // Jika ketukan jari terjadi DI LUAR kotak grafik
        if (!canvas.contains(e.target)) {
            const chart = Chart.getChart(canvas);
            
            if (chart) {
                // 1. Matikan/hilangkan efek bulatan pada garis (Active Elements)
                chart.setActiveElements([]);
                
                // 2. Matikan/hilangkan kotak detail angka (Tooltip)
                if (chart.tooltip) {
                    chart.tooltip.setActiveElements([], {x: 0, y: 0});
                }
                
                // 3. Render ulang untuk membersihkan sisa visualnya
                chart.update();
            }
        }
    });
});