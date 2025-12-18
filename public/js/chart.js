document.addEventListener("DOMContentLoaded", function () {
    "use strict";
    // Initialize Charts
    function initAdminCharts() {
        // 📊 Subscriber Growth Chart → Bar Chart
        if (document.getElementById("subscriberGrowthChart")) {
            fetch("/api/chart/subscribers")
                .then((response) => response.json())
                .then((data) => {
                    const labels = data.map((item) => item.month);
                    const values = data.map((item) => item.total);

                    const growthChart = new Chart(
                        document.getElementById("subscriberGrowthChart"),
                        {
                            type: "bar", // 🔄 from 'line' → 'bar'
                            data: {
                                labels: labels,
                                datasets: [
                                    {
                                        label: "New Subscribers",
                                        data: values,
                                        backgroundColor:
                                            "rgba(13, 110, 253, 0.7)",
                                        borderColor: "rgba(13, 110, 253, 1)",
                                        borderWidth: 1,
                                        barThickness: 50,
                                        maxBarThickness: 50,
                                    },
                                ],
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: true,
                                animations: {
                                    x: {
                                        from: 0, // 👈 يبدأ الرسم من أول المحور X (من اليسار)
                                    },
                                },
                                plugins: {
                                    legend: {
                                        display: true,
                                    },
                                    tooltip: {
                                        callbacks: {
                                            label: function (context) {
                                                return (
                                                    context.dataset.label +
                                                    ": " +
                                                    context.parsed.y +
                                                    " subscribers"
                                                );
                                            },
                                        },
                                    },
                                },
                                scales: {
                                    x: {
                                        offset: false, // 👈 ده اللي بيخلي العمود في اليسار
                                        grid: {
                                            color: "rgba(255, 255, 255, 0.1)",
                                        },
                                    },
                                    y: {
                                        beginAtZero: true,
                                        title: {
                                            display: true,
                                            text: "Subscribers",
                                        },
                                        grid: {
                                            color: "rgba(255, 255, 255, 0.1)",
                                        },
                                    },
                                },
                            },
                        }
                    );
                });
        }

        // 🍩 Membership Type Chart → Pie Chart (Circle)
        if (document.getElementById("membershipTypeChart")) {
            fetch("/api/chart/subscription-usage")
                .then((res) => res.json())
                .then((result) => {
                    const typeChart = new Chart(
                        document.getElementById("membershipTypeChart"),
                        {
                            type: "pie", // 🔄 from 'doughnut' → 'pie'
                            data: {
                                labels: result.labels,
                                datasets: [
                                    {
                                        data: result.data,
                                        backgroundColor: [
                                            "rgba(255, 193, 7, 0.8)",
                                            "rgba(13, 110, 253, 0.8)",
                                            "rgba(220, 53, 69, 0.8)",
                                            "rgba(40, 167, 69, 0.8)",
                                            "rgba(108, 117, 125, 0.8)",
                                            "rgba(255, 99, 132, 0.8)",
                                        ],
                                        borderWidth: 1,
                                    },
                                ],
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: true,
                                plugins: {
                                    legend: {
                                        position: "bottom",
                                    },
                                    tooltip: {
                                        callbacks: {
                                            label: function (context) {
                                                const label =
                                                    context.label || "";
                                                const value =
                                                    context.formattedValue ||
                                                    "";
                                                const total =
                                                    context.dataset.data.reduce(
                                                        (a, b) => a + b,
                                                        0
                                                    );
                                                const percentage = Math.round(
                                                    (context.raw / total) * 100
                                                );
                                                return `${label}: ${value} (${percentage}%)`;
                                            },
                                        },
                                    },
                                },
                            },
                        }
                    );
                });
        }
    }

    // Initialize admin dashboard functionality
    if (document.querySelector(".dashboard-container")) {
        initAdminCharts();
    }
});
