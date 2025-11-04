       // Dados simulados para diferentes períodos
        const dadosVendas = {
            hoje: {
                totalVendas: 2847,
                totalPedidos: 87,
                ticketMedio: 32.75,
                crescimento: '+12%',
                vendasHora: [45, 89, 156, 234, 287, 345, 423, 398, 367, 298, 234, 178, 145, 123, 167, 201, 245, 289, 334, 367, 298, 223, 156, 89],
                produtosMaisVendidos: {
                    labels: ['Cappuccino', 'Expresso', 'Croissant', 'Latte', 'Pão de Açúcar'],
                    data: [487, 392, 285, 234, 178]
                }
            },
            semana: {
                totalVendas: 18420,
                totalPedidos: 542,
                ticketMedio: 33.98,
                crescimento: '+8%',
                vendasHora: [2840, 3120, 3650, 4230, 3890, 2980, 2340],
                produtosMaisVendidos: {
                    labels: ['Cappuccino', 'Expresso', 'Latte', 'Croissant', 'Americano'],
                    data: [3240, 2890, 2340, 1890, 1560]
                }
            },
            mes: {
                totalVendas: 78950,
                totalPedidos: 2387,
                ticketMedio: 33.09,
                crescimento: '+15%',
                vendasHora: [12340, 13450, 15670, 18920, 16780, 14560, 12890, 11230, 9870, 8760, 7650, 8900, 10240, 11560, 12890, 13450, 14670, 15890, 16780, 17890, 18920, 17560, 16230, 14890, 13450, 12340, 11230, 10120, 9870, 8760],
                produtosMaisVendidos: {
                    labels: ['Cappuccino', 'Expresso', 'Latte', 'Americano', 'Croissant'],
                    data: [14560, 12340, 10890, 8760, 7650]
                }
            },
            ano: {
                totalVendas: 945600,
                totalPedidos: 28670,
                ticketMedio: 32.98,
                crescimento: '+22%',
                vendasHora: [67890, 72340, 78950, 84560, 89340, 94560, 98750, 102340, 95670, 89340, 82340, 78950],
                produtosMaisVendidos: {
                    labels: ['Cappuccino', 'Expresso', 'Latte', 'Americano', 'Frappuccino'],
                    data: [189340, 167890, 145670, 123450, 98760]
                }
            }
        };

        let currentFilter = 'hoje';
        let vendasChart = null;
        let produtosChart = null;

        function formatMoney(value) {
            return new Intl.NumberFormat('pt-BR', {
                style: 'currency',
                currency: 'BRL'
            }).format(value);
        }

        function formatNumber(value) {
            return new Intl.NumberFormat('pt-BR').format(value);
        }

        function updateStats(filter) {
            const data = dadosVendas[filter];
            
            document.getElementById('totalVendas').textContent = formatMoney(data.totalVendas);
            document.getElementById('totalPedidos').textContent = formatNumber(data.totalPedidos);
            document.getElementById('ticketMedio').textContent = formatMoney(data.ticketMedio);
            document.getElementById('crescimento').textContent = data.crescimento;
        }

        function createVendasChart(filter) {
            const ctx = document.getElementById('vendasHoraChart').getContext('2d');
            const data = dadosVendas[filter];
            
            if (vendasChart) {
                vendasChart.destroy();
            }

            let labels, dataLabel;
            
            switch(filter) {
                case 'hoje':
                    labels = Array.from({length: 24}, (_, i) => `${i}:00`);
                    dataLabel = 'Vendas por Hora';
                    break;
                case 'semana':
                    labels = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
                    dataLabel = 'Vendas por Dia';
                    break;
                case 'mes':
                    labels = Array.from({length: 30}, (_, i) => `${i + 1}`);
                    dataLabel = 'Vendas por Dia';
                    break;
                case 'ano':
                    labels = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
                    dataLabel = 'Vendas por Mês';
                    break;
            }

            vendasChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: dataLabel,
                        data: data.vendasHora,
                        borderColor: 'rgb(102, 126, 234)',
                        backgroundColor: 'rgba(102, 126, 234, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: 'rgb(102, 126, 234)',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0,0,0,0.1)'
                            },
                            ticks: {
                                callback: function(value) {
                                    return formatMoney(value);
                                }
                            }
                        },
                        x: {
                            grid: {
                                color: 'rgba(0,0,0,0.1)'
                            }
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },
                    animation: {
                        duration: 1000,
                        easing: 'easeOutQuart'
                    }
                }
            });
        }

        function createProdutosChart(filter) {
            const ctx = document.getElementById('produtosChart').getContext('2d');
            const data = dadosVendas[filter];
            
            if (produtosChart) {
                produtosChart.destroy();
            }

            produtosChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: data.produtosMaisVendidos.labels,
                    datasets: [{
                        data: data.produtosMaisVendidos.data,
                        backgroundColor: [
                            'rgba(102, 126, 234, 0.8)',
                            'rgba(118, 75, 162, 0.8)',
                            'rgba(240, 147, 251, 0.8)',
                            'rgba(245, 87, 108, 0.8)',
                            'rgba(74, 172, 254, 0.8)'
                        ],
                        borderColor: [
                            'rgb(102, 126, 234)',
                            'rgb(118, 75, 162)',
                            'rgb(240, 147, 251)',
                            'rgb(245, 87, 108)',
                            'rgb(74, 172, 254)'
                        ],
                        borderWidth: 2,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true,
                                font: {
                                    size: 12
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = formatMoney(context.parsed);
                                    return `${label}: ${value}`;
                                }
                            }
                        }
                    },
                    animation: {
                        animateRotate: true,
                        duration: 1000
                    }
                }
            });
        }

        function changeTimeFilter(filter) {
            currentFilter = filter;
            
            // Atualizar botões ativos
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
            
            // Mostrar loading
            showLoading();
            
            // Simular delay de carregamento para melhor UX
            setTimeout(() => {
                updateStats(filter);
                createVendasChart(filter);
                createProdutosChart(filter);
                hideLoading();
            }, 500);
        }

        function showLoading() {
            const chartContainers = document.querySelectorAll('.chart-wrapper');
            chartContainers.forEach(container => {
                container.innerHTML = '<div class="loading"><div class="spinner"></div></div>';
            });
        }

        function hideLoading() {
            const chartContainers = document.querySelectorAll('.chart-wrapper');
            chartContainers.forEach((container, index) => {
                if (index === 0) {
                    container.innerHTML = '<canvas id="vendasHoraChart"></canvas>';
                } else {
                    container.innerHTML = '<canvas id="produtosChart"></canvas>';
                }
            });
        }

        // Inicializar dashboard
        document.addEventListener('DOMContentLoaded', function() {
            updateStats(currentFilter);
            createVendasChart(currentFilter);
            createProdutosChart(currentFilter);
            
            // Atualizar dados a cada 30 segundos (simulação de dados em tempo real)
            setInterval(() => {
                if (currentFilter === 'hoje') {
                    // Simular pequenas variações nos dados
                    const variation = (Math.random() - 0.5) * 100;
                    dadosVendas.hoje.totalVendas += variation;
                    dadosVendas.hoje.totalPedidos += Math.floor((Math.random() - 0.5) * 5);
                    dadosVendas.hoje.ticketMedio = dadosVendas.hoje.totalVendas / dadosVendas.hoje.totalPedidos;
                    
                    updateStats('hoje');
                }
            }, 30000);
        });