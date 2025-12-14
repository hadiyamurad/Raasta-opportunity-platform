// Example data: program names and applicant counts
const programLabels = ["Program A", "Program B", "Program C", "Program D"];
const applicantData = [12, 25, 8, 30]; // replace with your actual numbers

// Update total applicants
document.getElementById("totalApplicants").innerText = applicantData.reduce((a, b) => a + b, 0);

const ctx = document.getElementById('applicantsOverview').getContext('2d');
const applicantsChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: programLabels,
        datasets: [{
            label: 'Applicants',
            data: applicantData,
            backgroundColor: 'rgba(54, 162, 235, 0.6)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1,
            borderRadius: 5
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: { enabled: true }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 5 }
            }
        }
    }
});


