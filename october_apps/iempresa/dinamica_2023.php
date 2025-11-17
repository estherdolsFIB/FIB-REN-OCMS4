<!DOCTYPE html>
<head>
<title>Din&agrave;mica</title>
<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
<?php
if(empty($_GET['sector'])){
	$sector = 4;
}else{
	$sector = $_GET['sector'];
}
?>
<script type="text/javascript" src="js/common.js"></script>
<script type="text/javascript" src="js/DropDown.js"></script>
<script type="text/javascript" src="js/fileit.js"></script>
<script type="text/javascript" src="js/tooltip.js"></script>

<script type="text/javascript">
	function numberWithCommas(x) {
		var parts = x.toString().split(".");
		return parts[0].replace(/\B(?=(\d{3})+(?=$))/g, ".") + (parts[1] ? "." + parts[1] : "");
	}
	
	function valueselect(sel) {
		  var value = sel.options[sel.selectedIndex].value;
		  window.location.href = "dinamica_2023.php?sector="+value;
	}
	
	function addCommas(n){
			var rx=  /(\d+)(\d{3})/;
			return String(n).replace(/^\d+/, function(w){
				while(rx.test(w)){
					w= w.replace(rx, '$1,$2');
				}
				return w;
			});
		}
	/*desde aquí per moure bolles*/
	  var click=false; // flag to indicate when shape has been clicked
    var clickX, clickY; // stores cursor location upon first click
    var moveX=0, moveY=0; // keeps track of overall transformation
    var lastMoveX=0, lastMoveY=0; // stores previous transformation (move)

    function mouseDown(evt){
	evt.preventDefault(); // Needed for Firefox to allow dragging correctly
	click=true;
	clickX = evt.clientX; 
	clickY = evt.clientY;
	//evt.target.setAttribute("fill","green");
    }

    function move(evt){
	evt.preventDefault();
	if(click){
	    moveX = lastMoveX + ( evt.clientX - clickX );
	    moveY = lastMoveY + ( evt.clientY - clickY );

	    evt.target.setAttribute("transform", "translate(" + moveX + "," + moveY + ")");
		//evt.target.setAttribute("cy",moveY);
		//evt.target.setAttribute("cx",moveX);
	}
    }

    function endMove(evt){
	click=false;
	lastMoveX = moveX;
	lastMoveY = moveY;
	//evt.target.setAttribute("fill","gray");
    }
	/*fin aquí*/
</script>

<style type="text/css">
.body{
  font-family: Inter,Arial,sans-serif;

}
#interactiveFooter {
  border-top: 1px solid #ddd;
  margin-top: 10px;
  padding-top: 12px;
}
.bolla{
/*cursor:move;*/
}

.storyHeader h1,
.storySummary {
  margin: auto;
  padding: 0;
  position: relative;
  width: 720px;
}

.storyHeader h1 {
  font-size: 28px;
  margin: 1em auto .3em auto;
}

</style>
<!--[if lte IE 8]>
  <img src="http://graphics8.nytimes.com/newsgraphics/2013/05/13/corporate-taxes/ee84b0191a75f5c652087293ab0efd4710e21f94/fallback.png" alt="chart" width="970">
<![endif]-->
<!--[if gt IE 8]><!-->
<style>

.g-content {
  position: relative;
  font-family: Inter,Arial,sans-serif;
  font-size:13px;
  width: 970px;
  height: 600px;
}

.g-annotations {
  font-size: 12px;
  line-height: 1.2em;
  position: absolute;
  top: 350px;
}

.g-annotation {
  color: #555;
  position: absolute;
  width: 140px;
}

.g-annotation .g-button {
  background: #004276;
  color: #fff;
  font-weight: bold;
  width: 140px;
}

.g-annotation .g-button:hover {
  background: #064d84;
}

.g-annotation .g-button:active {
  background: #002e5f;
}

.g-axis {
  pointer-events: none;
  
}

.g-axis line {
  fill: none;
  stroke: #000;
  shape-rendering: crispEdges;
}

.g-axis path {
  display: none;
}

.g-y.g-axis text {
  font: bold 14px sans-serif;
}

.g-y.g-axis line {
  stroke: #ccc;
  stroke-dasharray: 1,1;
  
}

.g-overall {
  pointer-events: none;
}

.g-overall line {
  stroke: #000;
  stroke-width: 1px;
}

.g-overall text {
  text-anchor: middle;
}

.g-sector circle {
  fill: #fff;
  padding:100px;
}

.g-sector circle2 {
  fill: #fff;
  stroke: #dedede;
  stroke-dasharray: 4,1;
  padding:100px;
}

.g-sector circle.g-active {
  stroke-width: 1px;
  
}

.g-searching .g-sector .g-match {
  stroke-width: 1px;
  stroke: #000;
}

.g-searching .g-sector circle:not(.g-match) {
  fill-opacity: .2;
}

.g-voronoi {
  fill: none;
  pointer-events: all;
}


/*BOTONS 1 */
.g-buttons {
  position:absolute;
  top:0px;
  left:480px;
}

.g-buttons .g-button {
  width: 10em;
  border: solid 1px #ddd;
  
}

.g-buttons .g-button:hover {
  border-color: #ccc;
  border-bottom-color: #bbb;

  color: #666;
}

.g-button {
  background: #fff;
  border: none;
  border-radius: 3px;
  border-bottom-color: #ccc;
  color: #888;
  cursor: pointer;
  font: inherit;
  font-size: 15px;
  line-height: 18px;
  margin: 0 -1px 0 0;
  padding: 8px 16px;
  white-space: nowrap;
}

.g-buttons .g-button.g-active,
.g-buttons .g-button:active {
  background: #f0f0f0;
  border-color: #ccc;
  border-top-color: #bbb;
  box-shadow: inset 0 1px 2px rgba(0,0,0,0.08);
  color: #222;
  font-weight: 600;
}

.g-buttons .g-button:first-child {
  border-radius: 5px 0 0 5px;
}

.g-buttons .g-button:last-child {
  border-radius: 0 5px 5px 0;
  margin-left: -5px;
}

.g-buttons .g-button:focus {
  z-index: 3;
}

.g-buttons .g-button.g-active {
  z-index: 2;
}

/*BOTONS 2*/
.g-buttons2 {
  margin: 40px 0 20px 25px;
  
}

.g-buttons2 .g-button2 {
  width: 10em;
  border: solid 1px #ddd;
}

.g-buttons2 .g-button2:hover {
  border-color: #ccc;
  border-bottom-color: #bbb;
  color: #666;
}

.g-button2 {
  background: #fff;
  border: none;
  border-radius: 3px;
  border-bottom-color: #ccc;
  color: #888;
  cursor: pointer;
  font: inherit;
  font-size: 15px;
  line-height: 18px;
  margin: 0 -1px 0 0;
  padding: 8px 16px;
  white-space: nowrap;
}

.g-buttons2 .g-button2.g-active2,
.g-buttons2 .g-button2:active {
  background: #f0f0f0;
  border-color: #ccc;
  border-top-color: #bbb;
  box-shadow: inset 0 1px 2px rgba(0,0,0,0.08);
  color: #222;
  font-weight: 600;
}

.g-buttons2 .g-button2:first-child {
  border-radius: 5px 0 0 5px;
  margin-right: -4px;
}

.g-buttons2 .g-button2:last-child {
  border-radius: 0 5px 5px 0;
  margin-left: -5px;
}

.g-buttons2 .g-button2:focus {
  z-index: 3;
}

.g-buttons .g-button2.g-active2 {
  z-index: 2;
}


.g-search {
  float: right;
  position: relative;
  margin-right: -10px;
}

.g-search input {
  width: 160px;
  height: 26px;
  font-size: 15px;
  font-family: Inter,Arial,sans-serif;
  padding: 4px 16px;
  border: solid 1px #ccc;
  border-radius: 4px;

}

.g-search .g-search-clear {
  position: absolute;
  right: 5px;
  top: 5px;
  background: #bbb;
  border: none;
  border-radius: 9px;
  color: #fff;
  font: 10px sans-serif;
  padding: 0;
  width: 18px;
  height: 18px;
}

.g-search .g-search-clear:hover {
  background: #aaa;
}

.g-key-color path {
  display: none;
}

.g-key-color line {
  stroke: #000;
  shape-rendering: crispEdges;
}

.g-arrows {
  position: absolute;
  pointer-events: none;
  top: 0;
  height: 0;
  width: 100%;
}

.g-arrow {
  position: absolute;
  bottom: 5px;
}

.g-arrow-vertical {
  width: 0;
  border-right: solid 1px #ccc;
}

.g-arrow-horizontal {
  height: 0;
  border-top: solid 1px #ccc;
}

.g-tip {
  position: absolute;
  pointer-events: none;
  width:300px;
  background-color:#FFFFFF;
}

.g-tip-shadow {
  position: absolute;

  width:300px;
 
  height: 100%;
}

.g-tip-content {
  position: absolute;
  margin:-30px;
  padding: 0px;
  -webkit-box-sizing: border-box;
  -moz-box-sizing: border-box;
  box-sizing: border-box;
  width:250px;
  background-color:#FFFFFF;
  height: auto;
  z-index:100;
  box-shadow: 0px 0px 4px 4px #ccc;
  font-size:14px;
}

.g-tip-box {
  position: absolute;
  fill: #fff;
  stroke-opacity: .2;
}

.g-tip-metric-value {

  float:right;
  padding-right:10px;
}

.g-tip-title1 {

  padding:5px;
  color:#444;
  text-align:center;
  font-weight:bold;
  font-size:15px;
  margin:5px;
}

.g-tip-title {

  padding:5px;
  color:#444;
  text-align:center;
  font-weight:bold;
  margin:5px;
}

.g-tip-title {
  margin-bottom: 4px;
 /* white-space: nowrap;
  text-overflow: ellipsis;*/
  overflow: hidden;
}

.g-tip-metric {
  clear: right;
  padding: 5px 0;
}

.g-tip-metric + .g-tip-metric {
  border-top: solid 1px #444;
	margin-left:5px;
	margin-right: 5px;
}



.g-tip-metric-name {
  color: #ffa101;
  padding:10px;
}

.g-sector-notes {
  color: #777;
  position: absolute;
  font-size: 13px;
  top: 20px;
  left: 10px;
  margin-top: 65px;
  width: 240px;
}

.g-sector-note {
  position: absolute;
}

.g-annotation b,
.g-sector-note b {
  color: #222;
  cursor: default;
}

</style>
</head>
<body id="interactiveABC" class="interactiveABC">
<div id="shell">


<!--close editionToggle -->
<div id="page" class="tabContent active"><div id="main"><div id="interactiveShell"><div class="columnGroup firstColumnGroup">
  <div class="ledeStory">
  <!--end .module insetHFullWidth -->
<div id="interactiveFreeFormMain">

<div class="g-content">
<!--<div class="g-annotations">
<div class="g-annotations-overall">
<div class="g-annotation" style="left:100px;">
<div class="g-arrows">
<div class="g-arrow g-arrow-vertical" style="left:50%;height:90px;"></div>
<div class="g-arrow g-arrow-horizontal" style="left:10%;width:80%;bottom:95px;"></div>
</div>
About one of every seven companies had an effective tax rate lower than 10 percent, including <b>Amazon</b> at 6 percent and <b>Verizon</b> at 9 percent. Nine companies paid no taxes at all.
</div>
<div class="g-annotation" style="left:260px;">
<div class="g-arrows">
<div class="g-arrow g-arrow-vertical" style="left:17px;height:153px;"></div>
</div>
Each circle represents a company, sized by its market capitalization. The largest is <b>Apple</b>, at more than $400 billion, with an effective tax rate of 14 percent.
</div>
<div class="g-annotation" style="left:440px;">
Combining earnings and taxes for all S.&P.&#xa0;500 companies gives an effective tax rate of 29.1 percent. But rates vary widely by industry.
<button class="g-button" data-view="sector" style="margin-top:20px;">Show Industries</button>
</div>
<div class="g-annotation" style="left:600px;">
<div class="g-arrows">
<div class="g-arrow g-arrow-vertical" style="bottom:55px;left:-50px;height:20px;"></div>
<div class="g-arrow g-arrow-vertical" style="bottom:55px;left:-14px;height:23px;"></div>
<div class="g-arrow g-arrow-vertical" style="bottom:55px;left:215px;height:46px;"></div>
<div class="g-arrow g-arrow-horizontal" style="bottom:54px;left:-50px;width:266px;"></div>
<div class="g-arrow g-arrow-vertical" style="left:50%;height:49px;"></div>
</div>
Three big energy firms paid the most taxes in absolute terms: <b>Exxon</b> $146 billion; <b>Chevron</b> $85 billion; and <b>ConocoPhillips</b> $58 billion.
</div>
<div class="g-annotation" style="left:780px;">
<div class="g-arrows">
<div class="g-arrow g-arrow-vertical" style="left:92px;height:87px;"></div>
</div>
Effective tax rates cannot be computed for several dozen companies because they lost money over the six-year period. For example, <b>A.I.G.</b> lost $83 billion while paying $8 billion in taxes. These companies are still included in overall tax rate calculations.
</div>
</div>
</div>-->
<div class="g-graphic">
<div class="g-search">
<input type="text" placeholder="Buscar por sector">
<button style="display:none;" class="g-search-clear">X</button>
</div>
<div class="g-buttons2">
<!--<button style="display:none;" class="g-button2 <?php if($sector==1){echo 'g-active2';}?>" onClick="javascript:window.location.href='http://impulsabalears.org/infografies/empresa/dinamica_2019.php?sector=1'">Variaci&oacute;n neta</button>-->
<button class="g-button2 <?php if($sector==4){echo 'g-active2';}?>" onClick="javascript:window.location.href='dinamica_2023.php?sector=4'">Rotación</button>
<button class="g-button2 <?php if($sector==2){echo 'g-active2';}?>" onClick="javascript:window.location.href='dinamica_2023.php?sector=2'">Natalidad</button>
<button class="g-button2 <?php if($sector==3){echo 'g-active2';}?>" onClick="javascript:window.location.href='dinamica_2023.php?sector=3'">Mortalidad</button>
</div>

<div class="g-buttons">
<button class="g-button g-active" data-view="overall">Vista general</button>
<button class="g-button" data-view="sector">Vista por tramo</button>
</div>

</div>
<div class="g-sector-notes"></div>
<div class="g-tip" style="width:150px;height:80px;display:none;">
<div class="g-tip-shadow"></div>
<svg class="g-tip-box" width="150" height="87">
<path transform="translate(75,91)" d="M0.5,-6.5l5,-5H74.5v-79H-74.5v79H-5Z"></path>
</svg>
<div class="g-tip-content">

<?php 
if($sector==1){
echo '<div class="g-tip-title1"></div>
<div class="g-tip-title"></div>
<div class="g-tip-metric" data-name="taxes">
<span class="g-tip-metric-name">Variaci&oacute;n neta</span>
<span class="g-tip-metric-value"></span>
</div>
<div class="g-tip-metric" data-name="rate">
<span class="g-tip-metric-name" style="margin-left:-5px;">Tasa de variaci&oacute;n neta</span>
<span class="g-tip-metric-value" style="margin-right:-5px;"></span>
</div>';
}else if($sector==2){
echo '<div class="g-tip-title1"></div>
<div class="g-tip-title"></div>
<div class="g-tip-metric" data-name="taxes">
<span class="g-tip-metric-name">Natalidad</span>
<span class="g-tip-metric-value"></span>
</div>
<div class="g-tip-metric" data-name="rate">
<span class="g-tip-metric-name" style="margin-left:-5px;">Tasa de natalidad</span>
<span class="g-tip-metric-value" style="margin-right:-5px;"></span>
</div>';
}else if ($sector==3){
echo '<div class="g-tip-title1"></div>
<div class="g-tip-title"></div>
<div class="g-tip-metric" data-name="taxes">
<span class="g-tip-metric-name">Mortalidad</span>
<span class="g-tip-metric-value"></span>
</div>
<div class="g-tip-metric" data-name="rate">
<span class="g-tip-metric-name" style="margin-left:-5px;">Tasa de mortalidad</span>
<span class="g-tip-metric-value" style="margin-right:-5px;"></span>
</div>';
}else if($sector==4){
echo '<div class="g-tip-title1"></div>
<div class="g-tip-title"></div>
<div class="g-tip-metric" data-name="taxes">
<span class="g-tip-metric-name">Rotaci&oacute;n</span>
<span class="g-tip-metric-value"></span>
</div>
<div class="g-tip-metric" data-name="rate">
<span class="g-tip-metric-name" style="margin-left:-5px;">Tasa de rotaci&oacute;n</span>
<span class="g-tip-metric-value" style="margin-right:-5px;"></span>
</div>';
}
?>
</div>
</div>
<span style="margin-left:60px;font-size:12px; font-family:Inter,Arial,sans-serif; font-color:#444">* Datos correspondientes al ejercicio 2020</span>
</div>

<script src="//graphics8.nytimes.com/newsgraphics/2013/05/13/corporate-taxes/ee84b0191a75f5c652087293ab0efd4710e21f94/lib.js"></script>
<script>

(function() {

var margin = {top: 60, right: 95, bottom: 30, left: 125},
    width = 970 - margin.left - margin.right,
    height,
    tickExtension = 20; // extend grid lines beyond scale range

var formatPercent = d3.format(".1%"),
    formatTenthPercent = d3.format(".1%"),
    formatNumber = d3.format(",.3s"),
    formatDollars = function(d) { return (d < 0 ? "-" : "") + "" + formatNumber(Math.abs(d)).replace(/G$/, ""); };

  var zoom = d3.behavior.zoom()
      .scaleExtent([1, 10])
      .on("zoom", zoomed);
	
  var drag = d3.behavior.drag()
      .origin(function(d) { return d; })
      .on("dragstart", dragstarted)
      .on("drag", dragged)
      .on("dragend", dragended);
	  
var nameAll = "";

var x = d3.scale.linear()
	<?php if($sector==1){echo'.domain([-0.1, .1])';}elseif($sector == 4){echo '.domain([.0, .3])';}else{echo '.domain([0, .2])';}?>
    
    .rangeRound([0, width - 60])
    .clamp(true)
    .nice();

var y = d3.scale.ordinal();

var y0 = d3.scale.ordinal()
    .domain([nameAll])
    .range([150]);

var r = d3.scale.sqrt()
    .domain([0, 1e9])
    .range([0, 1]);

var z = d3.scale.threshold()
    .domain([])
    .range([].reverse());

var xAxis = d3.svg.axis()
    .scale(x)
    .orient("top")
    .ticks(5)
    .tickFormat(formatPercent);

var yAxis = d3.svg.axis()
    .scale(y)
    .orient("left")
    .tickSize(-width + 60 - tickExtension * 2, 0)
    .tickPadding(6);

var quadtree = d3.geom.quadtree()
    .x(function(d) { return d.x; })
    .y(function(d) { return d.y; });

var svg = d3.select(".g-graphic").append("svg")
    .attr("height", 280 + margin.top + margin.bottom)
    .attr("width", width + margin.left + margin.right)
    .append("g")
    .attr("transform", "translate(" + margin.left + "," + margin.top + ")");

d3.select(".g-graphic").append("svg")
    .style("margin-top", "0px")
    .attr("height", 100)
    .attr("width", width + margin.left + margin.right)
  .append("g")
    .attr("transform", "translate(" + margin.left + "," + margin.top + ")")
    .call(renderChartKey);

var gx = svg.append("g")
    .attr("class", "g-x g-axis")
    .call(xAxis);

var tickLast = gx.selectAll(".g-x .tick:last-of-type");

tickLast.select("text")
    .text(function() { return "\u2265 " + this.textContent; });
	
var tickFirst = gx.selectAll(".g-x .tick:first-of-type");

tickFirst.select("text")
	<?php if($sector==1){echo '.text(function() { return  this.textContent + "\u2264 "; });';}else{echo '.text(function() { return  this.textContent; });';}?>
    

/*tickLast.select(function() { return this.parentNode.appendChild(this.cloneNode(true)); })
    .attr("transform", "translate(" + width + ",0)")
  .select("text")
    .text("N.A.");*/

var titleX = gx.append("text")
    .attr("class", "g-title")
    .attr("y", -9)
    .style("text-anchor", "end");

titleX.append("tspan")
    .attr("x", -30)
    .style("font-weight", "bold")
    .text("");

/*titleX.append("tspan")
    .attr("x", -30)
    .attr("dy", "1em")
    .text("2012");*/
<?php 
/*if($sector == 1){
	echo 'd3.csv("csv_dinamica_2019/companyies_es.csv", type, function(error, companies) {';
}else*/ if($sector == 2){
	echo 'd3.csv("csv_dinamica_2023/companyies_nat_es.csv", type, function(error, companies) {';
}else if ($sector==3){
	echo 'd3.csv("csv_dinamica_2023/companyies_mort_es.csv", type, function(error, companies) {';
}else if ($sector==4){
	echo 'd3.csv("csv_dinamica_2023/companyies_rot_es.csv", type, function(error, companies) {';
} ?>

  var sectors = d3.nest()
      .key(function(d) { return d.sector; })
      .entries(companies);

  // Compute the overall rate for all data.
  var overallRate = rate(d3.sum(companies, taxes), d3.sum(companies, earnings));

  // Compute the overall rate by sector.
  sectors.forEach(function(d) {
    d.rate = rate(d3.sum(d.values, taxes), d3.sum(d.values, earnings));
  });

  // Sort sectors by ascending overall rate.
  sectors.sort(function(a, b) {
    return b.rate - a.rate;
  });

  // Compute the rate for each company.
  companies.forEach(function(d) {
    d.rate = rate(d.taxes, d.earnings);
  });

  height = 220 * sectors.length;

  y
      .domain(sectors.map(function(d) { return d.key; }))
      .rangePoints([10, height], 1);

  svg.append("g")
      .attr("class", "g-y g-axis g-y-axis-sector")
      .attr("transform", "translate(-" + tickExtension + ",20)")
      .call(yAxis.scale(y))
      .call(yAxisWrap)
      .style("stroke-opacity", 0)
      .style("fill-opacity", 0)
    .selectAll(".tick text,.tick tspan")
      .attr("x", -95)
	  .style("display", "none")
      .style("text-anchor", "start");

  svg.append("g")
      .attr("class", "g-y g-axis g-y-axis-overall")
      .attr("transform", "translate(-" + tickExtension + ",0)")
      .call(yAxis.scale(y0))
      .call(yAxisWrap);
	
  var companyClip = svg.append("defs").selectAll("clipPath")
      .data(companies)
    .enter().append("clipPath")
      .attr("id", function(d, i) { return "g-clip-company-" + i; })
    .append("circle")
      .attr("cx", function(d) { return d.cx; })
      .attr("cy", function(d) { return d.cy - y0(nameAll); })
      .attr("r", function(d) { return r(d.capitalization) + 20; });
	  

  var gVoronoi = svg.append("g")
      .attr("class", "g-voronoi")

  gVoronoi.selectAll("path")
      .data(companies)
    .enter().append("path")
      .attr("clip-path", function(d, i) { return "url(#g-clip-company-" + i + ")"; })
      .on("mouseover", mouseover)
      .on("mouseout", mouseout);

  gVoronoi.call(updateVoronoi,
      function(d) { return d.cx; },
      function(d) { return d.cy + y0(nameAll); },
      280);

  var sector = svg.append("g")
      .attr("class", "g-sector")
    .selectAll("g")
      .data(sectors)
    .enter().append("g")
      .attr("transform", function(d) { return "translate(0," + y(d.key) + ")"; });

  var sectorNote = d3.select(".g-sector-notes")
      .style("opacity", 0)
      .style("display", "none")
    .selectAll("div")
      .data(sectors)
    .enter().append("div")
      .attr("class", "g-sector-note")
      .style("top", function(d) { return y(d.key) + "px"; })
      .html(function(d) { return sectorNoteByName[d.key]; });

  var sectorCompany = sector.append("g")
      .attr("class", "g-sector-company")
    .selectAll("circle")
      .data(function(d) { return d.values; })
    .enter().append("circle")
      .attr("cx", function(d) { return d.cx; })
      .attr("cy", function(d) { return d.cy - y(d.sector) + y0(nameAll); })
      .attr("r", function(d) { return r(d.capitalization); })
	  .attr("class","bolla")
	  //.attr("stroke",function(d) { return d.color; })
  //aqui color borde
  	 /* .attr("stroke","#f00")
	  .attr("stroke-width","0.5px")*/

	  .attr("onmousedown", "mouseDown(evt)")
	  .attr("onmousemove", "move(evt)")
	  .attr("onmouseup", "endMove(evt)")
	  .attr("onmouseout", "endMove(evt)")
	  .attr("transform", function(d) { return "translate(" + d.transformarX + "," + d.transformarY + ")"; })
      //.style("fill", function(d) { return isNaN(d.rate) ? null : z(d.rate); })
	  .style("fill", function(d) { return d.color; })
      .on("mouseover", mouseover)
      .on("mouseout", mouseout);
	  //.call(drag);

  var sectorOverall = sector.append("g")
      .attr("class", "g-overall")
      .attr("transform", function(d) { return "translate(" + x(d.rate) + "," + (y0(nameAll) - y(d.key)) + ")"; })
      .style("stroke-opacity", 0)
      .style("fill-opacity", 0);

  sectorOverall.append("line")
      .attr("y1", -100)
      .attr("y2", +127);

  var sectorOverallText = sectorOverall.append("text")
      .attr("y", -106);

  sectorOverallText.append("tspan")
      .attr("x", 0)
	  .attr("y", -40)
      .text(function(d) { return formatPercent(d.rate); });

  sectorOverallText.filter(function(d, i) { return !i; }).append("tspan")
      .attr("x", 0)
      .attr("dy", "-11")
      .style("font-size", "13px")
      .text("MEDIA");

  var overall = svg.append("g")
      .attr("class", "g-overall g-overall-all")
      .attr("transform", "translate(" + x(overallRate) + "," + y0(nameAll) + ")");

  overall.append("line")
  .attr("stroke-dasharray", "4,2")
      .attr("y1", -100)
      .attr("y2", +327);

  var overallText = overall.append("text")
      .attr("y", -106);

  overallText.append("tspan")
      .attr("x", 0)
      .style("font-size", "13px")
      .text(formatTenthPercent(overallRate));

  overallText.append("tspan")
      .attr("x", 0)
      .attr("dy", "-14")
      .style("font-size", "13px")
      .text("MEDIA");

  var currentView = "overall";

  d3.selectAll(".g-content button[data-view]")
      .datum(function(d) { return this.getAttribute("data-view"); })
      .on("click", transitionView);

  var searchInput = d3.select(".g-search input")
      .on("keyup", keyuped);

  var searchClear = d3.select(".g-search .g-search-clear")
      .on("click", function() {
        searchInput.property("value", "").node().blur();
        search();
      });

  var tip = d3.select(".g-tip");

  var tipMetric = tip.selectAll(".g-tip-metric")
      .datum(function() { return this.getAttribute("data-name"); });

  d3.selectAll(".g-annotations b,.g-sector-notes b")
      .datum(function() { return new RegExp("\\b" + d3.requote(this.textContent), "i"); })
      .on("mouseover", mouseoverAnnotation)
      .on("mouseout", mouseout);

  function keyuped() {
    if (d3.event.keyCode === 27) {
      this.value = "";
      this.blur();
    }
    search(this.value.trim());
  }

  function search(value) {
    if (value) {
      var re = new RegExp("\\b" + d3.requote(value), "i");
      svg.classed("g-searching", true);
      sectorCompany.classed("g-match", function(d) { return re.test(d.name) || re.test(d.sector) || (d.symbol && re.test(d.symbol)) || (d.alias && re.test(d.alias)); });
      var matches = d3.selectAll(".g-match");
      if (matches[0].length === 1) mouseover(matches.datum());
      else mouseout();
      searchClear.style("display", null);
    } else {
      mouseout();
      svg.classed("g-searching", false);
      sectorCompany.classed("g-match", false);
      searchClear.style("display", "none");
    }
  }

  function transitionView(view) {
    if (currentView === view) view = view === "overall" ? "sector" : "overall";
    d3.selectAll(".g-buttons button[data-view]").classed("g-active", function(v) { return v === view; })
    switch (currentView = view) {
      case "overall": return void transitionOverall();
      case "sector": return void transitionSector();
    }
  }

  function transitionOverall() {
    gVoronoi.style("display", "none");

    var transition = d3.transition()
        .duration(750);

    transition.select("svg")
        .delay(720)
        .attr("height", 280 + margin.top + margin.bottom)
        .each("end", function() {
          gVoronoi.call(updateVoronoi,
            function(d) { return d.cx; },
            function(d) { return d.cy + y0(nameAll); },
            280);
        });

    transition.select(".g-annotations-overall")
        .each("start", function() { this.style.display = "block"; })
        .style("opacity", 1);

    transition.select(".g-sector-notes")
        .style("opacity", 0)
        .each("end", function() { this.style.display = "none"; });

    transition.selectAll(".g-y-axis-sector")
        .style("stroke-opacity", 0)
        .style("fill-opacity", 0);

    transition.selectAll(".g-y-axis-overall")
        .style("stroke-opacity", 1)
        .style("fill-opacity", 1);

    var transitionOverall = transition.select(".g-overall-all")
        .delay(x(overallRate))
        .style("stroke-opacity", 1)
        .style("fill-opacity", 1);

    transitionOverall.select("line")
        .attr("y2", +127);

    transitionOverall.select("text")
        .attr("y", -106);

    var transitionSectorOverall = transition.selectAll(".g-sector .g-overall")
        .delay(function(d) { return x(d.rate); })
        .attr("transform", function(d) { return "translate(" + x(d.rate) + "," + (y0(nameAll) - y(d.key)) + ")"; })
        .style("stroke-opacity", 0)
        .style("fill-opacity", 0);

    transitionSectorOverall.select("line")
        .attr("y1", -100)
        .attr("y2", +127);

    transitionSectorOverall.select("text")
        .attr("y", -106);

    transition.selectAll(".g-sector-company circle")
        .delay(function(d) { return d.cx; })
        .attr("cx", function(d) { return d.cx; })
        .attr("cy", function(d) { return d.cy - y(d.sector) + y0(nameAll); });
  }

  function transitionSector() {
    gVoronoi.style("display", "none");

    var transition = d3.transition()
        .duration(750);

    transition.select("svg")
        .attr("height", height + margin.top + margin.bottom)
      .transition()
        .delay(720)
        .each("end", function() {
          gVoronoi.call(updateVoronoi,
            function(d) { return d.x; },
            function(d) { return y(d.sector) + d.y; },
            height);
        });

    transition.select(".g-annotations-overall")
        .style("opacity", 0)
        .each("end", function() { this.style.display = "none"; });

    transition.select(".g-sector-notes")
        .delay(250)
        .each("start", function() { this.style.display = "block"; })
        .style("opacity", 1);

    transition.selectAll(".g-y-axis-sector,.g-sector-note")
        .delay(250)
        .style("stroke-opacity", 1)
        .style("fill-opacity", 1);

    transition.selectAll(".g-y-axis-overall")
        .style("stroke-opacity", 0)
        .style("fill-opacity", 0);

    var transitionOverall = transition.select(".g-overall-all")
        .delay(x(overallRate))
        .style("stroke-opacity", 0)
        .style("fill-opacity", 0);

    transitionOverall.select("line")
        .attr("y2", height - y0(nameAll));

    var transitionSectorOverall = transition.selectAll(".g-sector .g-overall")
        .delay(function(d) { return x(d.rate); })
        .attr("transform", function(d) { return "translate(" + x(d.rate) + ",0)"; })
        .style("stroke-opacity", 1)
        .style("fill-opacity", 1);

    transitionSectorOverall.select("line")
        .attr("y1", -35)
		.attr("stroke-dasharray", "4,2")
        .attr("y2", +120);

    transitionSectorOverall.select("text")
        .attr("y", -31);

    transition.selectAll(".g-sector-company circle")
        .delay(function(d) { return d.x; })
        .attr("cx", function(d) { return d.x; })
        .attr("cy", function(d) { return d.y; });
  }

  function updateVoronoi(gVoronoi, x, y, height) {
    companyClip
        .attr("cx", x)
        .attr("cy", y);

    /*gVoronoi
        .style("display", null)
      .selectAll("path")
        .data(d3.geom.voronoi().x(x).y(y)(companies))
        .attr("d", function(d) { return "M" + d.join("L") + "Z"; })
        .datum(function(d) { return d.point; });*/
  }

  function mouseoverAnnotation(re) {
    var matches = sectorCompany.filter(function(d) { return re.test(d.name) || re.test(d.alias); }).classed("g-active", true);
    if (d3.sum(matches, function(d) { return d.length; }) === 1) mouseover(matches.datum());
    else tip.style("display", "none");
  }

  function mouseover(d) {
    sectorCompany.filter(function(c) { return c === d; }).classed("g-active", true);

    var dx, dy;
    if (currentView === "overall") dx = d.cx, dy = d.cy + y0(nameAll);
    else dx = d.x, dy = d.y + y(d.sector);
    dy -= 19, dx += 50; // margin fudge factors

    tip.style("display", null)
		.style("top", "230px")
        .style("left", "900px");
        /*.style("top", (dy - r(d.capitalization)) + "px")
        .style("left", dx + "px");*/

    tip.select(".g-tip-title")
        .text(d.alias || 'Sector: '+d.name.replace('$$$',','));
	
	tip.select(".g-tip-title1")
        .text('Tramo: '+d.sector);

    tipMetric.select(".g-tip-metric-value").text(function(name) {
      switch (name) {
        case "rate": return isNaN(d.rate) ? "N.A." : formatPercent(d.rate).toString().replace('.',',');
        case "taxes": return numberWithCommas(d.taxes/1000000);
        case "earnings": return formatDollars(d.earnings);
      }
    });
  }

  function mouseout() {
    tip.style("display", "none");
    sectorCompany.filter(".g-active").classed("g-active", false);
  }
});

function renderChartKey(g) {
  var formatPercent = d3.format(".0%"),
      formatNumber = d3.format(".0f");

  // A position encoding for the key only.
  var x = d3.scale.linear()
      .domain([0, .6])
      .range([0, 240]);

  var xAxis = d3.svg.axis()
      .scale(x)
      .orient("bottom")
      .tickSize(13)
      .tickValues(z.domain())
      .tickFormat(function(d) { return d === .5 ? formatPercent(d) : formatNumber(100 * d); });

  g.append("text")
      .attr("x", -15)
	  .attr("y", -26)
      .style("text-anchor", "end")
      .style("font-weight", "bold")
      .text("Tramos:");

  var gColor = g.append("g")
      .attr("class", "g-key-color")
      .attr("transform", "translate(140,-7)");

  gColor.selectAll("rect")
      .data(z.range().map(function(d, i) {
        return {
          x0: i ? x(z.domain()[i - 1]) : x.range()[0],
          x1: i < 4 ? x(z.domain()[i]) : x.range()[1],
          z: d
        };
      }))

	  
    /*.enter().append("rect")
      .attr("height", 8)
      .attr("x", function(d) { return d.x0; })
      .attr("width", function(d) { return d.x1 - d.x0; })
      .style("fill", function(d) { return d.z; });*/

  gColor.call(xAxis);

  var gColorText = g.append("text")
      .attr("x", 107)
	  .attr("y", -24)
      .style("text-anchor", "end");
	  
  var gColorText2 = g.append("text")
      .attr("x", 194)
	  .attr("y", -24)
      .style("text-anchor", "end");

  var gColorText3 = g.append("rect")
      .attr("height", 8)
      .attr("x", -5)
	  .attr("y", -33)
      .attr("width", 20)
      .style("fill", "#ffa101");
	
	  
  var gColorText4 = g.append("rect")
      .attr("height", 8)
      .attr("x", 135)
	  .attr("y", -33)
      .attr("width", 20)
      .style("fill", "#444444");

  /*gColorText.append("tspan")
      .style("font-weight", "bold")
      .text("Color");*/

  gColorText.append("tspan")
      .style("fill", "#444")
      .text("  Microempresa ");
	  
  gColorText2.append("tspan")
      .style("fill", "#444")
      .text("Resto ");

  var gSize = g.append("g")
      .attr("class", "g-key-size")
      .attr("transform", "translate(400,-30)");

  var gSizeInstance = gSize.selectAll("g")
      .data([1e10, 10e10, 50e10, 100e10])
    .enter().append("g")
      .attr("class", "g-sector");

  gSizeInstance.append("circle")
  	  .attr("stroke", "#ccc")
	  .attr("stroke-dasharray", "4,2")
      .attr("r", r);

  gSizeInstance.append("text")
      .attr("x", function(d) { return r(d) + 4; })
      .attr("dy", ".35em")
      .text(function(d) { if(Math.round(d / 1e8)==1){return "" + addCommas(Math.round(d / 1e8)).replace(',','.') + " empresa";}else{return "" + addCommas(Math.round(d / 1e8)).replace(',','.') + " ";} });

  var gSizeX = 0;

  gSizeInstance.attr("transform", function() {
    var t = "translate(" + gSizeX + ",3)";
    gSizeX += this.getBBox().width + 15;
    return t;
  });

  var gSizeText = g.append("text")
      .attr("x", 400 - 10)
	  .attr("y", -23)
      .style("text-anchor", "end");

  gSizeText.append("tspan")
      .style("font-weight", "bold")
      .text("Escala (empresas): ");

 /* gSizeText.append("tspan")
      .style("fill", "#777")
      .text(" estoc: ");*/
}

function zoomed() {
  gx.attr("transform", "translate(" + d3.event.translate + ")scale(" + d3.event.scale + ")");
}

function dragstarted(d) {
  d3.event.sourceEvent.stopPropagation();
  d3.select(this).classed("dragging", true);
}

/*function dragged(d) {
  d3.select(this).attr("cx", d.x = d3.event.x).attr("cy", d.y = d3.event.y);
}*/

function dragged(d) {
  d3.select(this).attr("cy", d.y = d3.event.y);
}

function dragended(d) {
  d3.select(this).classed("dragging", false);
}


function yAxisWrap(g) {
  g.selectAll(".tick text")
    .filter(function(d) { return /[ ]/.test(d) && this.getComputedTextLength() > margin.left - tickExtension - 10; })
      .attr("dy", null)
      .each(function(d) {
        d3.select(this).text(null).selectAll("tspan")
            .data(d.split(" "))
          .enter().append("tspan")
            .attr("x", this.getAttribute("x"))
            .attr("dy", function(d, i) { return (i * 1.35 - .35) + "em"; })
            .text(function(d) { return d; });
      });
}

function taxes(d) {
  return d.taxes;
}

function earnings(d) {
  return d.earnings;
}

function rate(taxes, earnings) {
  return earnings <= 0 ? NaN : taxes / earnings;
}

function type(d) {
  d.x = +d.x;
  d.y = +d.y;
  d.cx = +d.cx;
  d.cy = +d.cy;
  d.taxes *= 1e6;
  d.earnings *= 1e6;
  d.capitalization *= 1e6;
  return d;
}

var sectorNoteByName = {
  "MICROEMPRESA": "",
  "RESTO": ""
};

})()



</script>
<!--updated 2 -->
<!--[endif]-->
<!--pipeline: ee84b0191a75f5c652087293ab0efd4710e21f94 -->    </div><!--close main free form -->

</div><!--close .ledeStory -->
</div><!--close .columnGroup -->
</div><!--close #interactiveShell -->
</div><!--close #main -->

</div><!--close #page -->
</div><!--close #shell -->




 <!--<div style="position:absolute; top:573px; left:140px; width:20px; height:8px; background-color:#ffa101"></div>
 <div style="position:absolute; top:573px; left:300px; width:20px; height:8px; background-color:#444444"></div> 
  <div style="position:absolute; top:571px; left:170px; width:100px; font-family:Arial, Helvetica, sans-serif; font-size:13px ">Microempresas</div>
  <div style="position:absolute; top:571px; left:330px; width:100px; font-family:Arial, Helvetica, sans-serif; font-size:13px ">Otras</div>-->


</body>
</html>