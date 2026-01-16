<?php
require_once __DIR__ . '/../../config/BaseView.php';

class Chart extends BaseView {
    private $id;
    private $labels;
    private $values;
    private $type;

    public function __construct($id, $labels = [], $values = [], $type = 'pie'){
        $this->id = $id;
        $this->labels = $labels;
        $this->values = $values;
        $this->type = $type;
    }

    public function render(){
        $labelsJson = json_encode(array_values($this->labels));
        $valuesJson = json_encode(array_values($this->values));
        echo '<canvas id="' . htmlspecialchars($this->id) . '" style="max-width: 800px; margin: 20px 0;"></canvas>';
        // Use a safe loader: if Chart is available, create immediately, otherwise inject loader and create on load
        $chartType = ($this->type === 'line' ? 'line' : 'pie');
        $id = addslashes($this->id);
        echo '<script>';
        echo '(function(){';
        // create function to initialize the chart
        echo 'function __createChart_' . $id . '(){';
        echo '  var el = document.getElementById("' . $id . '"); if(!el) return; var ctx = el.getContext("2d"); new Chart(ctx, { type: "' . $chartType . '", data: { labels: ' . $labelsJson . ', datasets: [{ data: ' . $valuesJson . ', backgroundColor: ["#FF6384","#36A2EB","#FFCE56","#4BC0C0","#9966FF","#FF9F40","#C9CBCF"], borderColor: "#fff", borderWidth: 2 }] }, options: { responsive: true, plugins: { legend: { position: "top" } } } });';
        echo '}';
        // If Chart is present, create now
        echo 'if(window.Chart){ __createChart_' . $id . '(); } else {';
        // avoid injecting multiple loaders
        echo '  if(!document.querySelector("script[data-chartjs-loader]")){' ;
        echo '    var s = document.createElement("script"); s.src = "https://cdn.jsdelivr.net/npm/chart.js"; s.setAttribute("data-chartjs-loader","1"); s.onload = __createChart_' . $id . '; document.head.appendChild(s);';
        echo '  } else {';
        // loader exists but Chart not ready; attempt to wait a short while
        echo '    var checkInterval = setInterval(function(){ if(window.Chart){ clearInterval(checkInterval); __createChart_' . $id . '(); } }, 200);';
        echo '  }';
        echo '}';
        echo '})();';
        echo '</script>';
    }
}
?>