// Set new default font family and font color to mimic Bootstrap's default styling
Chart.defaults.global.defaultFontFamily = '"Comic Sans MS","Comic Sans",cursive';
Chart.defaults.global.defaultFontColor = '#292b2c';

// Incidencias agrupadas por tipo de problemática
var ctx = document.getElementById("myBarChart");
var incidentReports = [
  { number: "INC-2026-001", citizen: "Ciudadana de ejemplo 1", location: "Centro", issue: "Alumbrado público", date: "2026-10-01" },
  { number: "INC-2026-002", citizen: "Ciudadano de ejemplo 2", location: "Colonia Norte", issue: "Bache", date: "2026-10-02" },
  { number: "INC-2026-003", citizen: "Ciudadana de ejemplo 3", location: "Colonia Sur", issue: "Recolección de basura", date: "2026-10-03" },
  { number: "INC-2026-004", citizen: "Ciudadano de ejemplo 4", location: "Centro", issue: "Alumbrado público", date: "2026-10-04" },
  { number: "INC-2026-005", citizen: "Ciudadana de ejemplo 5", location: "Colonia Este", issue: "Fuga de agua", date: "2026-10-05" },
  { number: "INC-2026-006", citizen: "Ciudadano de ejemplo 6", location: "Colonia Norte", issue: "Bache", date: "2026-10-06" }
];
var issueTypes = ["Alumbrado público", "Bache", "Recolección de basura", "Fuga de agua"];
var incidentCounts = issueTypes.map(issue => incidentReports.filter(report => report.issue === issue).length);

var myBarChart = new Chart(ctx, {
  type: 'bar',
  data: {
    labels: issueTypes,
    datasets: [{
      label: "Incidencias reportadas",
      backgroundColor: "rgba(2,117,216,1)",
      borderColor: "rgba(2,117,216,1)",
      data: incidentCounts,
    }],
  },
  options: {
    scales: {
      xAxes: [{
        gridLines: {
          display: false
        },
        ticks: {
          maxTicksLimit: 6
        }
      }],
      yAxes: [{
        ticks: {
          min: 0,
          max: Math.max(...incidentCounts) + 1,
          maxTicksLimit: 5
        },
        gridLines: {
          display: true
        }
      }],
    },
    legend: {
      display: true
    },
    tooltips: {
      callbacks: {
        label: function (tooltipItem, data) {
          var issue = data.labels[tooltipItem.index];
          var reports = incidentReports.filter(report => report.issue === issue);
          return [`${reports.length} incidencias`, ...reports.map(report =>
            `${report.number} | ${report.citizen} | ${report.location} | ${report.issue} | ${report.date}`
          )];
        }
      }
    }
  }
});
