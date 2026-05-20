const studentsChartCanvas = document.getElementById("studentsChart");

if (studentsChartCanvas) {
  new Chart(studentsChartCanvas, {
    type: "bar",
    data: {
      labels: ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
      datasets: [
        {
          label: "Active users",
          data: [260, 310, 290, 360, 325, 430, 405],
          backgroundColor: "rgba(47, 140, 255, 0.82)",
          borderColor: "#2f8cff",
          borderWidth: 2,
          borderRadius: 8,
          borderSkipped: false,
          barPercentage: 0.72,
          categoryPercentage: 0.7
        },
        {
          label: "New signups",
          data: [35, 55, 42, 68, 48, 78, 70],
          backgroundColor: "rgba(19, 184, 154, 0.82)",
          borderColor: "#13b89a",
          borderWidth: 2,
          borderRadius: 8,
          borderSkipped: false,
          barPercentage: 0.72,
          categoryPercentage: 0.7
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          display: false
        },
        tooltip: {
          backgroundColor: "rgba(5, 18, 35, 0.95)",
          titleColor: "#ffffff",
          bodyColor: "#dbeafe",
          borderColor: "rgba(143, 232, 255, 0.25)",
          borderWidth: 1,
          padding: 12,
          displayColors: true
        }
      },
      scales: {
        x: {
          grid: {
            color: "rgba(255, 255, 255, 0.06)"
          },
          ticks: {
            color: "rgba(255, 255, 255, 0.68)",
            font: {
              weight: "bold"
            }
          }
        },
        y: {
          beginAtZero: true,
          max: 500,
          grid: {
            color: "rgba(255, 255, 255, 0.08)"
          },
          ticks: {
            color: "rgba(255, 255, 255, 0.68)",
            font: {
              weight: "bold"
            }
          }
        }
      }
    }
  });
}