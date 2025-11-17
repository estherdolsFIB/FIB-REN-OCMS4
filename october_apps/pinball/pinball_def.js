(function (cjs, an) {

var p; // shortcut to reference prototypes
var lib={};var ss={};var img={};
lib.webFontTxtInst = {}; 
var loadedTypekitCount = 0;
var loadedGoogleCount = 0;
var gFontsUpdateCacheList = [];
var tFontsUpdateCacheList = [];
lib.ssMetadata = [
		{name:"pinball_def_atlas_1", frames: [[0,786,585,1115],[1553,0,330,477],[587,786,1375,449],[587,1237,1285,426],[0,0,1551,784]]},
		{name:"pinball_def_atlas_2", frames: [[0,0,330,477],[0,479,330,477],[0,958,330,477],[0,1437,330,477],[332,0,330,477],[664,0,330,477],[996,0,330,477],[1328,0,330,477],[1660,0,330,477],[332,479,330,477],[332,958,330,477],[332,1437,330,477],[664,479,330,477],[664,958,330,477],[664,1437,330,477],[996,479,330,477],[1328,479,330,477],[1660,479,330,477],[996,958,330,477],[996,1437,330,477],[1328,958,330,477],[1660,958,330,477],[1328,1437,330,477],[1660,1437,284,413]]},
		{name:"pinball_def_atlas_3", frames: [[1900,460,101,101],[1023,460,148,140],[1610,460,287,50],[1315,460,293,59],[290,529,250,41],[1976,0,72,72],[132,572,73,73],[1976,74,72,72],[1173,460,140,140],[0,483,287,44],[289,483,287,44],[122,826,20,32],[474,572,59,59],[707,734,56,55],[542,529,23,32],[647,734,58,59],[366,705,22,32],[921,586,59,59],[1473,822,21,32],[982,602,59,59],[144,826,20,32],[1043,602,59,59],[765,734,56,55],[1580,564,23,32],[1502,564,76,77],[75,794,22,32],[1104,602,59,59],[1496,822,21,32],[1165,602,59,59],[881,826,20,32],[1226,602,59,59],[0,737,56,55],[1580,598,23,32],[1811,606,59,59],[174,794,22,32],[1872,606,59,59],[1519,822,21,32],[1933,606,59,59],[903,826,20,32],[1287,607,59,59],[58,737,56,55],[1470,607,23,32],[1348,607,59,59],[198,794,22,32],[1409,607,59,59],[1542,822,21,32],[535,612,59,59],[925,826,20,32],[596,612,59,59],[183,737,56,55],[424,765,23,32],[657,612,59,59],[222,794,22,32],[718,612,59,59],[294,823,21,32],[779,612,59,59],[0,828,20,32],[0,615,59,59],[241,737,56,55],[2000,789,23,32],[61,615,59,59],[246,794,22,32],[207,615,59,59],[317,823,21,32],[268,615,59,59],[22,828,20,32],[474,633,59,59],[451,755,56,55],[1249,790,23,32],[403,643,59,59],[270,794,22,32],[1470,643,59,59],[2000,823,21,32],[1531,643,59,59],[44,828,20,32],[329,644,59,59],[366,765,56,55],[1274,790,23,32],[122,647,59,59],[509,795,22,32],[921,647,59,59],[1249,824,21,32],[840,656,59,59],[66,828,20,32],[1592,658,59,59],[1450,765,56,55],[1299,790,23,32],[1653,658,59,59],[533,795,22,32],[1714,658,59,59],[1272,824,21,32],[982,663,59,59],[166,828,20,32],[1043,663,59,59],[1508,765,56,55],[1324,790,23,32],[1104,663,59,59],[557,795,22,32],[1165,663,59,59],[1295,824,21,32],[1226,663,59,59],[188,828,20,32],[1775,667,59,59],[299,766,56,55],[1349,790,23,32],[1836,667,59,59],[581,795,22,32],[1897,667,59,59],[1318,824,21,32],[1958,667,59,59],[210,828,20,32],[1287,668,59,59],[116,769,56,55],[1374,790,23,32],[1348,668,59,59],[605,795,22,32],[1409,668,59,59],[1341,824,21,32],[851,586,68,68],[232,828,20,32],[535,673,59,59],[901,769,56,55],[1399,790,23,32],[596,673,59,59],[629,795,22,32],[657,673,59,59],[1364,824,21,32],[718,673,59,59],[254,828,20,32],[779,673,59,59],[823,778,56,55],[1424,790,23,32],[0,676,59,59],[653,795,22,32],[61,676,59,59],[1387,824,21,32],[183,676,59,59],[496,829,20,32],[244,676,59,59],[1566,780,56,55],[707,791,23,32],[464,694,59,59],[677,795,22,32],[331,572,70,70],[1410,824,21,32],[390,704,59,59],[518,829,20,32],[1470,704,59,59],[1624,780,56,55],[732,791,23,32],[1531,704,59,59],[424,799,22,32],[305,705,59,59],[701,825,21,32],[122,708,59,59],[540,829,20,32],[901,708,59,59],[1682,780,56,55],[757,791,23,32],[840,717,59,59],[448,812,22,32],[1592,719,59,59],[724,825,21,32],[1653,719,59,59],[562,829,20,32],[403,572,69,69],[959,785,56,55],[782,791,23,32],[1714,719,59,59],[472,812,22,32],[962,724,59,59],[747,825,21,32],[1023,724,59,59],[584,829,20,32],[1084,724,59,59],[1017,785,56,55],[0,794,23,32],[1145,724,59,59],[357,822,22,32],[1206,724,59,59],[770,825,21,32],[1775,728,59,59],[606,829,20,32],[1836,728,59,59],[1075,785,56,55],[25,794,23,32],[1897,728,59,59],[381,822,22,32],[1958,728,59,59],[793,825,21,32],[1267,729,59,59],[628,829,20,32],[1328,729,59,59],[1133,785,56,55],[50,794,23,32],[1389,729,59,59],[1449,822,22,32],[525,734,59,59],[99,826,21,32],[586,734,59,59],[1191,785,56,55],[868,483,101,101],[1605,555,101,101],[1708,555,101,101],[953,0,1021,21],[953,23,1021,21],[953,46,1021,21],[953,69,1021,21],[953,92,1021,21],[953,115,1021,21],[539,138,1021,21],[0,161,1021,21],[1023,161,1021,21],[0,184,1021,21],[1023,184,1021,21],[0,207,1021,21],[1023,207,1021,21],[0,230,1021,21],[1023,230,1021,21],[0,253,1021,21],[1023,253,1021,21],[0,276,1021,21],[1023,276,1021,21],[0,299,1021,21],[1023,299,1021,21],[0,322,1021,21],[1023,322,1021,21],[0,345,1021,21],[1023,345,1021,21],[0,368,1021,21],[1023,368,1021,21],[0,391,1021,21],[1023,391,1021,21],[0,414,1021,21],[1023,414,1021,21],[0,437,1021,21],[1023,437,1021,21],[0,460,1021,21],[578,483,288,41],[1610,512,288,41],[1315,521,288,41],[578,526,288,41],[0,529,288,41],[2003,460,24,73],[971,483,24,73],[2035,460,3,447],[1811,563,222,41],[1994,606,38,46],[1820,789,34,46],[1856,789,34,46],[1892,789,34,46],[1928,789,34,46],[0,0,537,144],[1964,789,34,46],[207,572,122,41],[706,569,143,41],[1315,564,185,41],[0,572,130,41],[542,569,162,41],[539,0,412,119],[1740,789,38,46],[2046,148,2,141],[997,483,23,46],[2046,291,2,141],[1780,789,38,46],[2046,434,2,141],[997,531,23,46]]}
];



lib.updateListCache = function (cacheList) {		
	for(var i = 0; i < cacheList.length; i++) {		
		if(cacheList[i].cacheCanvas)		
			cacheList[i].updateCache();		
	}		
};		

lib.addElementsToCache = function (textInst, cacheList) {		
	var cur = textInst;		
	while(cur != null && cur != exportRoot) {		
		if(cacheList.indexOf(cur) != -1)		
			break;		
		cur = cur.parent;		
	}		
	if(cur != exportRoot) {		
		var cur2 = textInst;		
		var index = cacheList.indexOf(cur);		
		while(cur2 != null && cur2 != cur) {		
			cacheList.splice(index, 0, cur2);		
			cur2 = cur2.parent;		
			index++;		
		}		
	}		
	else {		
		cur = textInst;		
		while(cur != null && cur != exportRoot) {		
			cacheList.push(cur);		
			cur = cur.parent;		
		}		
	}		
};		

lib.gfontAvailable = function(family, totalGoogleCount) {		
	lib.properties.webfonts[family] = true;		
	var txtInst = lib.webFontTxtInst && lib.webFontTxtInst[family] || [];		
	for(var f = 0; f < txtInst.length; ++f)		
		lib.addElementsToCache(txtInst[f], gFontsUpdateCacheList);		

	loadedGoogleCount++;		
	if(loadedGoogleCount == totalGoogleCount) {		
		lib.updateListCache(gFontsUpdateCacheList);		
	}		
};		

lib.tfontAvailable = function(family, totalTypekitCount) {		
	lib.properties.webfonts[family] = true;		
	var txtInst = lib.webFontTxtInst && lib.webFontTxtInst[family] || [];		
	for(var f = 0; f < txtInst.length; ++f)		
		lib.addElementsToCache(txtInst[f], tFontsUpdateCacheList);		

	loadedTypekitCount++;		
	if(loadedTypekitCount == totalTypekitCount) {		
		lib.updateListCache(tFontsUpdateCacheList);		
	}		
};
(lib.AnMovieClip = function(){
	this.actionFrames = [];
	this.ignorePause = false;
	this.gotoAndPlay = function(positionOrLabel){
		cjs.MovieClip.prototype.gotoAndPlay.call(this,positionOrLabel);
	}
	this.play = function(){
		cjs.MovieClip.prototype.play.call(this);
	}
	this.gotoAndStop = function(positionOrLabel){
		cjs.MovieClip.prototype.gotoAndStop.call(this,positionOrLabel);
	}
	this.stop = function(){
		cjs.MovieClip.prototype.stop.call(this);
	}
}).prototype = p = new cjs.MovieClip();
// symbols:



(lib.CachedBmp_594 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(0);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_593 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(1);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_592 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(2);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_591 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(3);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_590 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(4);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_589 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(5);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_588 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(6);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_587 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(7);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_586 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(8);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_585 = function() {
	this.initialize(ss["pinball_def_atlas_1"]);
	this.gotoAndStop(0);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_584 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(9);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_583 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(10);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_582 = function() {
	this.initialize(ss["pinball_def_atlas_1"]);
	this.gotoAndStop(1);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_581 = function() {
	this.initialize(ss["pinball_def_atlas_2"]);
	this.gotoAndStop(0);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_580 = function() {
	this.initialize(ss["pinball_def_atlas_2"]);
	this.gotoAndStop(1);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_579 = function() {
	this.initialize(ss["pinball_def_atlas_2"]);
	this.gotoAndStop(2);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_578 = function() {
	this.initialize(ss["pinball_def_atlas_2"]);
	this.gotoAndStop(3);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_577 = function() {
	this.initialize(ss["pinball_def_atlas_2"]);
	this.gotoAndStop(4);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_576 = function() {
	this.initialize(ss["pinball_def_atlas_2"]);
	this.gotoAndStop(5);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_575 = function() {
	this.initialize(ss["pinball_def_atlas_2"]);
	this.gotoAndStop(6);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_574 = function() {
	this.initialize(ss["pinball_def_atlas_2"]);
	this.gotoAndStop(7);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_573 = function() {
	this.initialize(ss["pinball_def_atlas_2"]);
	this.gotoAndStop(8);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_572 = function() {
	this.initialize(ss["pinball_def_atlas_2"]);
	this.gotoAndStop(9);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_571 = function() {
	this.initialize(ss["pinball_def_atlas_2"]);
	this.gotoAndStop(10);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_570 = function() {
	this.initialize(ss["pinball_def_atlas_2"]);
	this.gotoAndStop(11);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_569 = function() {
	this.initialize(ss["pinball_def_atlas_2"]);
	this.gotoAndStop(12);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_568 = function() {
	this.initialize(ss["pinball_def_atlas_2"]);
	this.gotoAndStop(13);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_567 = function() {
	this.initialize(ss["pinball_def_atlas_2"]);
	this.gotoAndStop(14);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_566 = function() {
	this.initialize(ss["pinball_def_atlas_2"]);
	this.gotoAndStop(15);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_565 = function() {
	this.initialize(ss["pinball_def_atlas_2"]);
	this.gotoAndStop(16);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_564 = function() {
	this.initialize(ss["pinball_def_atlas_2"]);
	this.gotoAndStop(17);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_563 = function() {
	this.initialize(ss["pinball_def_atlas_2"]);
	this.gotoAndStop(18);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_562 = function() {
	this.initialize(ss["pinball_def_atlas_2"]);
	this.gotoAndStop(19);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_561 = function() {
	this.initialize(ss["pinball_def_atlas_2"]);
	this.gotoAndStop(20);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_560 = function() {
	this.initialize(ss["pinball_def_atlas_2"]);
	this.gotoAndStop(21);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_559 = function() {
	this.initialize(ss["pinball_def_atlas_2"]);
	this.gotoAndStop(22);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_558 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(11);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_966 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(12);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_965 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(13);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_555 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(14);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_964 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(15);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_553 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(16);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_963 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(17);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_551 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(18);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_962 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(19);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_549 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(20);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_961 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(21);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_960 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(22);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_546 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(23);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_959 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(24);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_544 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(25);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_958 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(26);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_542 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(27);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_957 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(28);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_540 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(29);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_956 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(30);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_955 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(31);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_537 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(32);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_954 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(33);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_535 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(34);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_953 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(35);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_533 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(36);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_952 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(37);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_531 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(38);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_951 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(39);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_950 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(40);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_528 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(41);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_949 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(42);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_526 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(43);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_948 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(44);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_524 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(45);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_947 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(46);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_522 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(47);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_946 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(48);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_945 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(49);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_519 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(50);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_944 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(51);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_517 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(52);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_943 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(53);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_515 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(54);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_942 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(55);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_513 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(56);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_941 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(57);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_940 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(58);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_510 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(59);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_939 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(60);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_508 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(61);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_938 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(62);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_506 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(63);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_937 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(64);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_504 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(65);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_936 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(66);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_935 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(67);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_501 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(68);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_934 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(69);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_499 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(70);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_933 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(71);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_497 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(72);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_932 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(73);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_495 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(74);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_931 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(75);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_930 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(76);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_492 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(77);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_929 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(78);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_490 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(79);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_928 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(80);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_488 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(81);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_927 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(82);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_486 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(83);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_926 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(84);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_925 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(85);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_483 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(86);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_924 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(87);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_481 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(88);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_923 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(89);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_479 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(90);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_922 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(91);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_477 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(92);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_921 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(93);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_920 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(94);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_474 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(95);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_919 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(96);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_472 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(97);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_918 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(98);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_470 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(99);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_917 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(100);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_468 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(101);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_916 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(102);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_915 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(103);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_465 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(104);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_914 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(105);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_463 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(106);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_913 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(107);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_461 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(108);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_912 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(109);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_459 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(110);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_911 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(111);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_910 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(112);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_456 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(113);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_909 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(114);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_454 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(115);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_908 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(116);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_452 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(117);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_907 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(118);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_450 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(119);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_906 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(120);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_905 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(121);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_447 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(122);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_904 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(123);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_445 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(124);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_903 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(125);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_443 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(126);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_902 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(127);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_441 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(128);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_901 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(129);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_900 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(130);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_438 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(131);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_899 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(132);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_436 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(133);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_898 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(134);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_434 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(135);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_897 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(136);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_432 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(137);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_896 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(138);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_895 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(139);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_429 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(140);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_894 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(141);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_427 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(142);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_893 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(143);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_425 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(144);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_892 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(145);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_423 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(146);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_891 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(147);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_890 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(148);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_420 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(149);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_889 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(150);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_418 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(151);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_888 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(152);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_416 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(153);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_887 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(154);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_414 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(155);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_886 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(156);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_885 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(157);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_411 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(158);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_884 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(159);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_409 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(160);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_883 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(161);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_407 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(162);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_882 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(163);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_405 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(164);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_881 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(165);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_880 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(166);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_402 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(167);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_879 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(168);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_400 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(169);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_878 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(170);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_398 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(171);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_877 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(172);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_396 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(173);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_876 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(174);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_875 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(175);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_393 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(176);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_874 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(177);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_391 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(178);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_873 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(179);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_389 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(180);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_872 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(181);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_387 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(182);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_871 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(183);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_870 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(184);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_384 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(185);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_869 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(186);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_382 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(187);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_868 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(188);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_380 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(189);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_867 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(190);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_378 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(191);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_866 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(192);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_865 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(193);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_375 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(194);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_864 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(195);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_373 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(196);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_863 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(197);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_371 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(198);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_862 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(199);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_369 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(200);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_368 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(201);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_367 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(202);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_366 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(203);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_861 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(204);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_860 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(205);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_859 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(206);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_858 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(207);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_857 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(208);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_856 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(209);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_855 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(210);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_854 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(211);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_853 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(212);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_852 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(213);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_851 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(214);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_850 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(215);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_849 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(216);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_848 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(217);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_847 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(218);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_846 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(219);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_845 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(220);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_844 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(221);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_843 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(222);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_842 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(223);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_841 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(224);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_840 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(225);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_839 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(226);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_838 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(227);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_837 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(228);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_836 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(229);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_835 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(230);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_834 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(231);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_833 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(232);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_832 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(233);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_831 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(234);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_830 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(235);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_829 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(236);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_828 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(237);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_331 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(238);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_330 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(239);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_329 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(240);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_328 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(241);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_327 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(242);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_326 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(243);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_325 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(244);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_324 = function() {
	this.initialize(img.CachedBmp_324);
}).prototype = p = new cjs.Bitmap();
p.nominalBounds = new cjs.Rectangle(0,0,2364,1330);


(lib.CachedBmp_323 = function() {
	this.initialize(ss["pinball_def_atlas_1"]);
	this.gotoAndStop(2);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_322 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(245);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_321 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(246);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_320 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(247);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_319 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(248);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_827 = function() {
	this.initialize(ss["pinball_def_atlas_1"]);
	this.gotoAndStop(3);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_317 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(249);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_316 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(250);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_315 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(251);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_826 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(252);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_313 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(253);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_825 = function() {
	this.initialize(ss["pinball_def_atlas_2"]);
	this.gotoAndStop(23);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_311 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(254);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_310 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(255);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_309 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(256);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_308 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(257);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_307 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(258);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_824 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(259);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_305 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(260);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_304 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(261);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_303 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(262);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_302 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(263);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_301 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(264);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_300 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(265);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_299 = function() {
	this.initialize(ss["pinball_def_atlas_3"]);
	this.gotoAndStop(266);
}).prototype = p = new cjs.Sprite();



(lib.CachedBmp_823 = function() {
	this.initialize(ss["pinball_def_atlas_1"]);
	this.gotoAndStop(4);
}).prototype = p = new cjs.Sprite();
// helper functions:

function mc_symbol_clone() {
	var clone = this._cloneProps(new this.constructor(this.mode, this.startPosition, this.loop, this.reversed));
	clone.gotoAndStop(this.currentFrame);
	clone.paused = this.paused;
	clone.framerate = this.framerate;
	return clone;
}

function getMCSymbolPrototype(symbol, nominalBounds, frameBounds) {
	var prototype = cjs.extend(symbol, cjs.MovieClip);
	prototype.clone = mc_symbol_clone;
	prototype.nominalBounds = nominalBounds;
	prototype.frameBounds = frameBounds;
	return prototype;
	}


(lib.Tween19 = function(mode,startPosition,loop,reversed) {
if (loop == null) { loop = true; }
if (reversed == null) { reversed = false; }
	var props = new Object();
	props.mode = mode;
	props.startPosition = startPosition;
	props.labels = {};
	props.loop = loop;
	props.reversed = reversed;
	cjs.MovieClip.apply(this,[props]);

	// Layer_1
	this.instance = new lib.CachedBmp_594();
	this.instance.setTransform(-25.9,-24.65,0.5,0.5);

	this.timeline.addTween(cjs.Tween.get(this.instance).wait(1));

	this._renderFirstFrame();

}).prototype = p = new cjs.MovieClip();
p.nominalBounds = new cjs.Rectangle(-25.9,-24.6,50.5,50.5);


(lib.Tween18 = function(mode,startPosition,loop,reversed) {
if (loop == null) { loop = true; }
if (reversed == null) { reversed = false; }
	var props = new Object();
	props.mode = mode;
	props.startPosition = startPosition;
	props.labels = {};
	props.loop = loop;
	props.reversed = reversed;
	cjs.MovieClip.apply(this,[props]);

	// Layer_1
	this.instance = new lib.CachedBmp_593();
	this.instance.setTransform(-25.8,-24.5,0.3505,0.3505);

	this.timeline.addTween(cjs.Tween.get(this.instance).wait(1));

	this._renderFirstFrame();

}).prototype = p = new cjs.MovieClip();
p.nominalBounds = new cjs.Rectangle(-25.8,-24.5,51.900000000000006,49.1);


(lib.Tween12 = function(mode,startPosition,loop,reversed) {
if (loop == null) { loop = true; }
if (reversed == null) { reversed = false; }
	var props = new Object();
	props.mode = mode;
	props.startPosition = startPosition;
	props.labels = {};
	props.loop = loop;
	props.reversed = reversed;
	cjs.MovieClip.apply(this,[props]);

	// Layer_1
	this.shape = new cjs.Shape();
	this.shape.graphics.f("#FFFFFF").s().p("AkQBpQgLgGgDgMQgDgNAGgLQAGgKALgEIHgiaQAXgIAVAMQAWAMAGAXQAGAXgMAVQgNAUgYAFIntBqIgHAAQgIAAgHgEgADfhIQgJACgFAIQgEAIACAJQADAJAHAFQAIAEAJgCQAJgCAFgJQAFgIgDgIQgCgJgIgFQgGgDgGAAIgFABg");
	this.shape.setTransform(22,-10.95,0.9998,0.9998,-16.1414,0,0,24.4,-4);

	this.timeline.addTween(cjs.Tween.get(this.shape).wait(1));

	this._renderFirstFrame();

}).prototype = p = new cjs.MovieClip();
p.nominalBounds = new cjs.Rectangle(-26,-17.5,52.1,35);


(lib.Tween8 = function(mode,startPosition,loop,reversed) {
if (loop == null) { loop = true; }
if (reversed == null) { reversed = false; }
	var props = new Object();
	props.mode = mode;
	props.startPosition = startPosition;
	props.labels = {};
	props.loop = loop;
	props.reversed = reversed;
	cjs.MovieClip.apply(this,[props]);

	// Layer_1
	this.instance = new lib.CachedBmp_592();
	this.instance.setTransform(-73.3,-15.65,0.5,0.5);

	this.timeline.addTween(cjs.Tween.get(this.instance).wait(1));

	this._renderFirstFrame();

}).prototype = p = new cjs.MovieClip();
p.nominalBounds = new cjs.Rectangle(-73.3,-15.6,143.5,25);


(lib.Tween7 = function(mode,startPosition,loop,reversed) {
if (loop == null) { loop = true; }
if (reversed == null) { reversed = false; }
	var props = new Object();
	props.mode = mode;
	props.startPosition = startPosition;
	props.labels = {};
	props.loop = loop;
	props.reversed = reversed;
	cjs.MovieClip.apply(this,[props]);

	// Layer_1
	this.instance = new lib.CachedBmp_591();
	this.instance.setTransform(-73.05,-11.2,0.5,0.5);

	this.timeline.addTween(cjs.Tween.get(this.instance).wait(1));

	this._renderFirstFrame();

}).prototype = p = new cjs.MovieClip();
p.nominalBounds = new cjs.Rectangle(-73,-11.2,146.5,29.5);


(lib.text1 = function(mode,startPosition,loop,reversed) {
if (loop == null) { loop = true; }
if (reversed == null) { reversed = false; }
	var props = new Object();
	props.mode = mode;
	props.startPosition = startPosition;
	props.labels = {};
	props.loop = loop;
	props.reversed = reversed;
	cjs.MovieClip.apply(this,[props]);

	// Layer_1
	this.instance = new lib.CachedBmp_590();
	this.instance.setTransform(-62.5,-10.15,0.5,0.5);

	this.timeline.addTween(cjs.Tween.get(this.instance).wait(1));

	this._renderFirstFrame();

}).prototype = getMCSymbolPrototype(lib.text1, new cjs.Rectangle(-62.5,-10.1,125,20.5), null);


(lib.Roda_esquerra = function(mode,startPosition,loop,reversed) {
if (loop == null) { loop = true; }
if (reversed == null) { reversed = false; }
	var props = new Object();
	props.mode = mode;
	props.startPosition = startPosition;
	props.labels = {};
	props.loop = loop;
	props.reversed = reversed;
	cjs.MovieClip.apply(this,[props]);

	// flash0_ai
	this.instance = new lib.CachedBmp_589();
	this.instance.setTransform(-17.9,-17.9,0.5,0.5);

	this.timeline.addTween(cjs.Tween.get(this.instance).wait(673));

	this._renderFirstFrame();

}).prototype = p = new cjs.MovieClip();
p.nominalBounds = new cjs.Rectangle(-17.9,-17.9,36,36);


(lib.Roda_dreta = function(mode,startPosition,loop,reversed) {
if (loop == null) { loop = true; }
if (reversed == null) { reversed = false; }
	var props = new Object();
	props.mode = mode;
	props.startPosition = startPosition;
	props.labels = {};
	props.loop = loop;
	props.reversed = reversed;
	cjs.MovieClip.apply(this,[props]);

	// flash0_ai
	this.instance = new lib.CachedBmp_587();
	this.instance.setTransform(-17.9,-17.9,0.5,0.5);

	this.instance_1 = new lib.CachedBmp_588();
	this.instance_1.setTransform(-18.15,-18.15,0.5,0.5);

	this.timeline.addTween(cjs.Tween.get({}).to({state:[{t:this.instance}]}).to({state:[{t:this.instance_1}]},28).wait(646));

	this._renderFirstFrame();

}).prototype = p = new cjs.MovieClip();
p.nominalBounds = new cjs.Rectangle(-18.1,-18.1,36.5,36.5);


(lib.PlayButton = function(mode,startPosition,loop,reversed) {
if (loop == null) { loop = true; }
if (reversed == null) { reversed = false; }
	var props = new Object();
	props.mode = mode;
	props.startPosition = startPosition;
	props.labels = {};
	props.loop = loop;
	props.reversed = reversed;
	cjs.MovieClip.apply(this,[props]);

	// Layer_1
	this.instance = new lib.CachedBmp_586();
	this.instance.setTransform(-34.95,-34.9,0.5,0.5);

	this.timeline.addTween(cjs.Tween.get(this.instance).wait(1));

	this._renderFirstFrame();

}).prototype = p = new cjs.MovieClip();
p.nominalBounds = new cjs.Rectangle(-34.9,-34.9,70,70);


(lib.ClipGroup = function(mode,startPosition,loop,reversed) {
if (loop == null) { loop = true; }
if (reversed == null) { reversed = false; }
	var props = new Object();
	props.mode = mode;
	props.startPosition = startPosition;
	props.labels = {};
	props.loop = loop;
	props.reversed = reversed;
	cjs.MovieClip.apply(this,[props]);

	// Layer_2 (mask)
	var mask = new cjs.Shape();
	mask._off = true;
	mask.graphics.p("EgWPAnZMAAAhOxMAsfAAAMAAABOxg");
	mask.setTransform(146.175,255.9);

	// Layer_3
	this.instance = new lib.CachedBmp_585();
	this.instance.setTransform(0,0,0.5,0.5);

	var maskedShapeInstanceList = [this.instance];

	for(var shapedInstanceItr = 0; shapedInstanceItr < maskedShapeInstanceList.length; shapedInstanceItr++) {
		maskedShapeInstanceList[shapedInstanceItr].mask = mask;
	}

	this.timeline.addTween(cjs.Tween.get(this.instance).wait(1));

	this._renderFirstFrame();

}).prototype = getMCSymbolPrototype(lib.ClipGroup, new cjs.Rectangle(3.8,3.8,284.8,504.3), null);


(lib.molla = function(mode,startPosition,loop,reversed) {
if (loop == null) { loop = true; }
if (reversed == null) { reversed = false; }
	var props = new Object();
	props.mode = mode;
	props.startPosition = startPosition;
	props.labels = {};
	props.loop = loop;
	props.reversed = reversed;
	cjs.MovieClip.apply(this,[props]);

	// molla
	this.instance = new lib.CachedBmp_325();
	this.instance.setTransform(-5.95,-18.25,0.5,0.5);

	this.instance_1 = new lib.CachedBmp_326();
	this.instance_1.setTransform(-5.95,-18.25,0.5,0.5);

	this.timeline.addTween(cjs.Tween.get({}).to({state:[{t:this.instance}]}).to({state:[{t:this.instance_1}]},19).wait(1));

	this._renderFirstFrame();

}).prototype = p = new cjs.MovieClip();
p.nominalBounds = new cjs.Rectangle(-5.9,-18.2,12,36.5);


(lib.bolla2 = function(mode,startPosition,loop,reversed) {
if (loop == null) { loop = true; }
if (reversed == null) { reversed = false; }
	var props = new Object();
	props.mode = mode;
	props.startPosition = startPosition;
	props.labels = {};
	props.loop = loop;
	props.reversed = reversed;
	cjs.MovieClip.apply(this,[props]);

	// bolla
	this.shape = new cjs.Shape();
	this.shape.graphics.f("#FFA101").s().p("AAAA/QgZAAgTgSQgTgTABgaQgBgZATgTQATgSAZAAQAaAAATASQATATgBAZQABAagTATQgTASgaAAIAAAAg");
	this.shape.setTransform(93,-15,1,1,0,0,0,93,-15);

	this.timeline.addTween(cjs.Tween.get(this.shape).wait(1));

	this._renderFirstFrame();

}).prototype = getMCSymbolPrototype(lib.bolla2, new cjs.Rectangle(-6.3,-6.3,12.7,12.7), null);


(lib.bolla = function(mode,startPosition,loop,reversed) {
if (loop == null) { loop = true; }
if (reversed == null) { reversed = false; }
	var props = new Object();
	props.mode = mode;
	props.startPosition = startPosition;
	props.labels = {};
	props.loop = loop;
	props.reversed = reversed;
	cjs.MovieClip.apply(this,[props]);

	// bolla
	this.shape = new cjs.Shape();
	this.shape.graphics.f("#FFA101").s().p("AAAA/QgZAAgTgSQgTgTABgaQgBgZATgTQATgSAZAAQAaAAATASQATATgBAZQABAagTATQgTASgaAAIAAAAg");
	this.shape.setTransform(93,-15,1,1,0,0,0,93,-15);

	this.timeline.addTween(cjs.Tween.get(this.shape).wait(1));

	this._renderFirstFrame();

}).prototype = getMCSymbolPrototype(lib.bolla, new cjs.Rectangle(-6.3,-6.3,12.7,12.7), null);


(lib.bolla11 = function(mode,startPosition,loop,reversed) {
if (loop == null) { loop = true; }
if (reversed == null) { reversed = false; }
	var props = new Object();
	props.mode = mode;
	props.startPosition = startPosition;
	props.labels = {};
	props.loop = loop;
	props.reversed = reversed;
	cjs.MovieClip.apply(this,[props]);

	// bolla2
	this.instance = new lib.bolla2();
	this.instance._off = true;

	this.timeline.addTween(cjs.Tween.get(this.instance).wait(34).to({_off:false},0).wait(66));

	this._renderFirstFrame();

}).prototype = p = new cjs.MovieClip();
p.nominalBounds = new cjs.Rectangle(-6.3,-6.3,12.7,12.7);


(lib.Tween6 = function(mode,startPosition,loop,reversed) {
if (loop == null) { loop = true; }
if (reversed == null) { reversed = false; }
	var props = new Object();
	props.mode = mode;
	props.startPosition = startPosition;
	props.labels = {};
	props.loop = loop;
	props.reversed = reversed;
	cjs.MovieClip.apply(this,[props]);

	// Layer_1
	this.instance = new lib.bolla2();

	this.instance_1 = new lib.bolla11();
	this.instance_1.setTransform(0,0.1);

	this.timeline.addTween(cjs.Tween.get({}).to({state:[{t:this.instance_1},{t:this.instance}]}).wait(1));

	this._renderFirstFrame();

}).prototype = p = new cjs.MovieClip();
p.nominalBounds = new cjs.Rectangle(-6.3,-6.3,12.7,12.7);


(lib.Tween5 = function(mode,startPosition,loop,reversed) {
if (loop == null) { loop = true; }
if (reversed == null) { reversed = false; }
	var props = new Object();
	props.mode = mode;
	props.startPosition = startPosition;
	props.labels = {};
	props.loop = loop;
	props.reversed = reversed;
	cjs.MovieClip.apply(this,[props]);

	// Layer_1
	this.instance = new lib.bolla2();

	this.instance_1 = new lib.bolla11();
	this.instance_1.setTransform(0,0.1);

	this.timeline.addTween(cjs.Tween.get({}).to({state:[{t:this.instance_1},{t:this.instance}]}).wait(1));

	this._renderFirstFrame();

}).prototype = p = new cjs.MovieClip();
p.nominalBounds = new cjs.Rectangle(-6.3,-6.3,12.7,12.7);


(lib.Pinballscene = function(mode,startPosition,loop,reversed) {
if (loop == null) { loop = true; }
if (reversed == null) { reversed = false; }
	var props = new Object();
	props.mode = mode;
	props.startPosition = startPosition;
	props.labels = {};
	props.loop = loop;
	props.reversed = reversed;
	cjs.MovieClip.apply(this,[props]);

	// timeline functions:
	this.frame_0 = function() {
		this.stop();
		
		function playAnimationStart() {
			this.play();
		}
		
		this.play_btn.addEventListener("click",playAnimationStart.bind(this));
	}
	this.frame_186 = function() {
		this.stop();
	}
	this.frame_375 = function() {
		this.stop();
	}
	this.frame_673 = function() {
		this.stop();
	}

	// actions tween:
	this.timeline.addTween(cjs.Tween.get(this).call(this.frame_0).wait(186).call(this.frame_186).wait(189).call(this.frame_375).wait(298).call(this.frame_673).wait(1));

	// level_UP
	this.text = new cjs.Text("NIVEL 1", "normal 400 67px 'tk-abolition-soft'", "#EF7926");
	this.text.textAlign = "center";
	this.text.lineHeight = 83;
	this.text.lineWidth = 254;
	this.text.parent = this;
	this.text.setTransform(-25.55,-101.6);
	if(!lib.properties.webfonts['tk-abolition-soft']) {
		lib.webFontTxtInst['tk-abolition-soft'] = lib.webFontTxtInst['tk-abolition-soft'] || [];
		lib.webFontTxtInst['tk-abolition-soft'].push(this.text);
	}
	this.text._off = true;

	this.timeline.addTween(cjs.Tween.get(this.text).wait(1).to({_off:false},0).wait(16).to({_off:true},1).wait(171).to({_off:false,text:"NIVEL 2"},0).wait(16).to({_off:true},1).wait(173).to({_off:false,text:"NIVEL 3"},0).wait(16).to({_off:true},1).wait(85).to({_off:false,scaleX:0.2394,scaleY:0.2394,x:-25.45,y:-72.6,text:"bonus 2,27"},0).wait(1).to({scaleX:0.2844,scaleY:0.2844,x:-25.395,y:-74.3011},0).wait(1).to({scaleX:0.3294,scaleY:0.3294,x:-25.39,y:-76.0022},0).wait(1).to({scaleX:0.3744,scaleY:0.3744,x:-25.385,y:-77.7032},0).wait(1).to({scaleX:0.4194,scaleY:0.4194,x:-25.33,y:-79.4043},0).wait(1).to({scaleX:0.4645,scaleY:0.4645,x:-25.3251,y:-81.1054},0).wait(1).to({scaleX:0.5095,scaleY:0.5095,x:-25.2701,y:-82.8065},0).wait(1).to({scaleX:0.5545,scaleY:0.5545,x:-25.2651,y:-84.5075},0).wait(1).to({scaleX:0.5995,scaleY:0.5995,x:-25.2601,y:-86.2086},0).wait(1).to({scaleX:0.6445,scaleY:0.6445,x:-25.2051,y:-87.9097},0).wait(1).to({scaleX:0.6895,scaleY:0.6895,x:-25.2001,y:-89.6108},0).wait(1).to({scaleX:0.7345,scaleY:0.7345,x:-25.1951,y:-91.3119},0).wait(1).to({scaleX:0.7795,scaleY:0.7795,x:-25.1401,y:-93.0129},0).wait(1).to({scaleX:0.8245,scaleY:0.8245,x:-25.1351,y:-94.714},0).wait(1).to({scaleX:0.8695,scaleY:0.8695,x:-25.1301,y:-96.4151},0).wait(1).to({scaleX:0.9145,scaleY:0.9145,x:-25.0752,y:-98.1162},0).wait(1).to({scaleX:0.9595,scaleY:0.9595,x:-25.0702,y:-99.8172},0).wait(1).to({scaleX:1.0045,scaleY:1.0045,x:-25.0652,y:-101.5183},0).wait(1).to({scaleX:1.0495,scaleY:1.0495,x:-25.0102,y:-103.2194},0).wait(1).to({scaleX:1.0945,scaleY:1.0945,x:-25.0052,y:-104.9205},0).wait(72).to({x:-24.2,y:-104.85},0).wait(1).to({x:-24.2016,y:-104.8505},0).wait(70).to({x:-23.3,y:-104.85},0).wait(1).to({x:-23.3016,y:-104.8505},0).wait(30));

	// LEVELUP_fons
	this.shape = new cjs.Shape();
	this.shape.graphics.f("rgba(255,161,1,0.329)").s().p("EgZFAopMAAAhRRMAyLAAAMAAABRRg");
	this.shape.setTransform(-24.8,-69.7);

	this.shape_1 = new cjs.Shape();
	this.shape_1.graphics.f("rgba(255,161,1,0.329)").s().p("EgZBAopMAAAhRRMAyDAAAMAAABRRg");
	this.shape_1.setTransform(-25.225,-69.7);
	this.shape_1._off = true;

	this.shape_2 = new cjs.Shape();
	this.shape_2.graphics.f("rgba(255,161,1,0)").s().p("EgY3AopMAAAhRRMAxvAAAMAAABRRg");
	this.shape_2.setTransform(-25.175,-69.7);

	this.shape_3 = new cjs.Shape();
	this.shape_3.graphics.f("rgba(255,161,1,0.031)").s().p("EgY8AopMAAAhRRMAx5AAAMAAABRRg");
	this.shape_3.setTransform(-24.725,-70.15);

	this.shape_4 = new cjs.Shape();
	this.shape_4.graphics.f("rgba(255,161,1,0.059)").s().p("EgZCAopMAAAhRRMAyFAAAMAAABRRg");
	this.shape_4.setTransform(-24.275,-70.6);

	this.shape_5 = new cjs.Shape();
	this.shape_5.graphics.f("rgba(255,161,1,0.09)").s().p("EgZHAopMAAAhRRMAyPAAAMAAABRRg");
	this.shape_5.setTransform(-23.8,-71.05);

	this.shape_6 = new cjs.Shape();
	this.shape_6.graphics.f("rgba(255,161,1,0.122)").s().p("EgZMAopMAAAhRRMAyZAAAMAAABRRg");
	this.shape_6.setTransform(-23.35,-71.5);

	this.shape_7 = new cjs.Shape();
	this.shape_7.graphics.f("rgba(255,161,1,0.149)").s().p("EgZSAopMAAAhRRMAylAAAMAAABRRg");
	this.shape_7.setTransform(-22.9,-71.95);

	this.shape_8 = new cjs.Shape();
	this.shape_8.graphics.f("rgba(255,161,1,0.18)").s().p("EgZXAopMAAAhRRMAywAAAMAAABRRg");
	this.shape_8.setTransform(-22.45,-72.45);

	this.shape_9 = new cjs.Shape();
	this.shape_9.graphics.f("rgba(255,161,1,0.208)").s().p("EgZdAopMAAAhRRMAy7AAAMAAABRRg");
	this.shape_9.setTransform(-22,-72.9);

	this.shape_10 = new cjs.Shape();
	this.shape_10.graphics.f("rgba(255,161,1,0.239)").s().p("EgZjAopMAAAhRRMAzHAAAMAAABRRg");
	this.shape_10.setTransform(-21.55,-73.35);

	this.shape_11 = new cjs.Shape();
	this.shape_11.graphics.f("rgba(255,161,1,0.271)").s().p("EgZoAopMAAAhRRMAzRAAAMAAABRRg");
	this.shape_11.setTransform(-21.075,-73.8);

	this.shape_12 = new cjs.Shape();
	this.shape_12.graphics.f("rgba(255,161,1,0.298)").s().p("EgZtAopMAAAhRRMAzbAAAMAAABRRg");
	this.shape_12.setTransform(-20.625,-74.25);

	this.shape_13 = new cjs.Shape();
	this.shape_13.graphics.f("rgba(255,161,1,0.329)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_13.setTransform(-20.175,-74.7);
	this.shape_13._off = true;

	this.shape_14 = new cjs.Shape();
	this.shape_14.graphics.f("rgba(255,161,1,0.31)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_14.setTransform(-20.175,-70);

	this.shape_15 = new cjs.Shape();
	this.shape_15.graphics.f("rgba(255,161,1,0.29)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_15.setTransform(-20.175,-70.3);

	this.shape_16 = new cjs.Shape();
	this.shape_16.graphics.f("rgba(255,161,1,0.267)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_16.setTransform(-20.175,-70.65);

	this.shape_17 = new cjs.Shape();
	this.shape_17.graphics.f("rgba(255,161,1,0.247)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_17.setTransform(-20.175,-70.95);

	this.shape_18 = new cjs.Shape();
	this.shape_18.graphics.f("rgba(255,161,1,0.227)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_18.setTransform(-20.175,-71.25);

	this.shape_19 = new cjs.Shape();
	this.shape_19.graphics.f("rgba(255,161,1,0.208)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_19.setTransform(-20.175,-71.55);

	this.shape_20 = new cjs.Shape();
	this.shape_20.graphics.f("rgba(255,161,1,0.184)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_20.setTransform(-20.175,-71.9);

	this.shape_21 = new cjs.Shape();
	this.shape_21.graphics.f("rgba(255,161,1,0.165)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_21.setTransform(-20.175,-72.2);

	this.shape_22 = new cjs.Shape();
	this.shape_22.graphics.f("rgba(255,161,1,0.145)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_22.setTransform(-20.175,-72.5);

	this.shape_23 = new cjs.Shape();
	this.shape_23.graphics.f("rgba(255,161,1,0.125)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_23.setTransform(-20.175,-72.8);

	this.shape_24 = new cjs.Shape();
	this.shape_24.graphics.f("rgba(255,161,1,0.102)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_24.setTransform(-20.175,-73.15);

	this.shape_25 = new cjs.Shape();
	this.shape_25.graphics.f("rgba(255,161,1,0.082)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_25.setTransform(-20.175,-73.45);

	this.shape_26 = new cjs.Shape();
	this.shape_26.graphics.f("rgba(255,161,1,0.063)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_26.setTransform(-20.175,-73.75);

	this.shape_27 = new cjs.Shape();
	this.shape_27.graphics.f("rgba(255,161,1,0.043)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_27.setTransform(-20.175,-74.05);

	this.shape_28 = new cjs.Shape();
	this.shape_28.graphics.f("rgba(255,161,1,0.02)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_28.setTransform(-20.175,-74.4);

	this.shape_29 = new cjs.Shape();
	this.shape_29.graphics.f("rgba(255,161,1,0)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_29.setTransform(-20.175,-74.7);
	this.shape_29._off = true;

	this.shape_30 = new cjs.Shape();
	this.shape_30.graphics.f("rgba(255,161,1,0.031)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_30.setTransform(-20.175,-70.15);

	this.shape_31 = new cjs.Shape();
	this.shape_31.graphics.f("rgba(255,161,1,0.059)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_31.setTransform(-20.175,-70.6);

	this.shape_32 = new cjs.Shape();
	this.shape_32.graphics.f("rgba(255,161,1,0.09)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_32.setTransform(-20.175,-71.05);

	this.shape_33 = new cjs.Shape();
	this.shape_33.graphics.f("rgba(255,161,1,0.122)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_33.setTransform(-20.175,-71.5);

	this.shape_34 = new cjs.Shape();
	this.shape_34.graphics.f("rgba(255,161,1,0.149)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_34.setTransform(-20.175,-71.95);

	this.shape_35 = new cjs.Shape();
	this.shape_35.graphics.f("rgba(255,161,1,0.18)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_35.setTransform(-20.175,-72.45);

	this.shape_36 = new cjs.Shape();
	this.shape_36.graphics.f("rgba(255,161,1,0.239)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_36.setTransform(-20.175,-73.35);

	this.shape_37 = new cjs.Shape();
	this.shape_37.graphics.f("rgba(255,161,1,0.271)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_37.setTransform(-20.175,-73.8);

	this.shape_38 = new cjs.Shape();
	this.shape_38.graphics.f("rgba(255,161,1,0.298)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_38.setTransform(-20.175,-74.25);

	this.shape_39 = new cjs.Shape();
	this.shape_39.graphics.f("rgba(255,161,1,0.318)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_39.setTransform(-20.175,-69.7);

	this.shape_40 = new cjs.Shape();
	this.shape_40.graphics.f("rgba(255,161,1,0.278)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_40.setTransform(-20.175,-69.7);

	this.shape_41 = new cjs.Shape();
	this.shape_41.graphics.f("rgba(255,161,1,0.259)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_41.setTransform(-20.175,-69.7);

	this.shape_42 = new cjs.Shape();
	this.shape_42.graphics.f("rgba(255,161,1,0.235)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_42.setTransform(-20.175,-69.7);

	this.shape_43 = new cjs.Shape();
	this.shape_43.graphics.f("rgba(255,161,1,0.216)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_43.setTransform(-20.175,-69.7);

	this.shape_44 = new cjs.Shape();
	this.shape_44.graphics.f("rgba(255,161,1,0.196)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_44.setTransform(-20.175,-69.7);

	this.shape_45 = new cjs.Shape();
	this.shape_45.graphics.f("rgba(255,161,1,0.176)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_45.setTransform(-20.175,-69.7);

	this.shape_46 = new cjs.Shape();
	this.shape_46.graphics.f("rgba(255,161,1,0.153)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_46.setTransform(-20.175,-69.7);

	this.shape_47 = new cjs.Shape();
	this.shape_47.graphics.f("rgba(255,161,1,0.133)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_47.setTransform(-20.175,-69.7);

	this.shape_48 = new cjs.Shape();
	this.shape_48.graphics.f("rgba(255,161,1,0.114)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_48.setTransform(-20.175,-69.7);

	this.shape_49 = new cjs.Shape();
	this.shape_49.graphics.f("rgba(255,161,1,0.094)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_49.setTransform(-20.175,-69.7);

	this.shape_50 = new cjs.Shape();
	this.shape_50.graphics.f("rgba(255,161,1,0.071)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_50.setTransform(-20.175,-69.7);

	this.shape_51 = new cjs.Shape();
	this.shape_51.graphics.f("rgba(255,161,1,0.051)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_51.setTransform(-20.175,-69.7);

	this.shape_52 = new cjs.Shape();
	this.shape_52.graphics.f("rgba(255,161,1,0.012)").s().p("EgZzAopMAAAhRRMAznAAAMAAABRRg");
	this.shape_52.setTransform(-20.175,-69.7);

	this.shape_53 = new cjs.Shape();
	this.shape_53.graphics.f("rgba(255,163,7,0)").s().p("EgZzAnuMAAAhPbMAznAAAMAAABPbg");
	this.shape_53.setTransform(-20.175,-70.8);

	this.shape_54 = new cjs.Shape();
	this.shape_54.graphics.f("rgba(255,165,13,0)").s().p("EgZzAmzMAAAhNlMAznAAAMAAABNlg");
	this.shape_54.setTransform(-20.175,-70.875);

	this.shape_55 = new cjs.Shape();
	this.shape_55.graphics.f("rgba(255,168,19,0)").s().p("EgZzAl4MAAAhLvMAznAAAMAAABLvg");
	this.shape_55.setTransform(-20.175,-70.975);

	this.shape_56 = new cjs.Shape();
	this.shape_56.graphics.f("rgba(255,170,25,0)").s().p("EgZzAk9MAAAhJ5MAznAAAMAAABJ5g");
	this.shape_56.setTransform(-20.175,-71.075);

	this.shape_57 = new cjs.Shape();
	this.shape_57.graphics.f("rgba(255,172,31,0)").s().p("EgZzAkCMAAAhIDMAznAAAMAAABIDg");
	this.shape_57.setTransform(-20.175,-71.15);

	this.shape_58 = new cjs.Shape();
	this.shape_58.graphics.f("rgba(255,174,36,0)").s().p("EgZzAjIMAAAhGPMAznAAAMAAABGPg");
	this.shape_58.setTransform(-20.175,-71.25);

	this.shape_59 = new cjs.Shape();
	this.shape_59.graphics.f("rgba(255,176,42,0)").s().p("EgZzAiNMAAAhEYMAznAAAMAAABEYg");
	this.shape_59.setTransform(-20.175,-71.35);

	this.shape_60 = new cjs.Shape();
	this.shape_60.graphics.f("rgba(255,178,48,0)").s().p("EgZzAhSMAAAhCjMAznAAAMAAABCjg");
	this.shape_60.setTransform(-20.175,-71.425);

	this.shape_61 = new cjs.Shape();
	this.shape_61.graphics.f("rgba(255,181,54,0)").s().p("EgZzAgXMAAAhAtMAznAAAMAAABAtg");
	this.shape_61.setTransform(-20.175,-71.525);

	this.shape_62 = new cjs.Shape();
	this.shape_62.graphics.f("rgba(255,183,60,0)").s().p("A5zfcMAAAg+3MAznAAAMAAAA+3g");
	this.shape_62.setTransform(-20.175,-71.625);

	this.shape_63 = new cjs.Shape();
	this.shape_63.graphics.f("rgba(255,185,66,0)").s().p("A5zehMAAAg9BMAznAAAMAAAA9Bg");
	this.shape_63.setTransform(-20.175,-71.725);

	this.shape_64 = new cjs.Shape();
	this.shape_64.graphics.f("rgba(255,187,72,0)").s().p("A5zdmMAAAg7LMAznAAAMAAAA7Lg");
	this.shape_64.setTransform(-20.175,-71.825);

	this.shape_65 = new cjs.Shape();
	this.shape_65.graphics.f("rgba(255,189,78,0)").s().p("A5zcrMAAAg5VMAznAAAMAAAA5Vg");
	this.shape_65.setTransform(-20.175,-71.925);

	this.shape_66 = new cjs.Shape();
	this.shape_66.graphics.f("rgba(255,192,84,0)").s().p("A5zbxMAAAg3hMAznAAAMAAAA3hg");
	this.shape_66.setTransform(-20.175,-72);

	this.shape_67 = new cjs.Shape();
	this.shape_67.graphics.f("rgba(255,194,90,0)").s().p("A5za1MAAAg1pMAznAAAMAAAA1pg");
	this.shape_67.setTransform(-20.175,-72.1);

	this.shape_68 = new cjs.Shape();
	this.shape_68.graphics.f("rgba(255,196,96,0)").s().p("A5zZ7MAAAgz1MAznAAAMAAAAz1g");
	this.shape_68.setTransform(-20.175,-72.2);

	this.shape_69 = new cjs.Shape();
	this.shape_69.graphics.f("rgba(255,198,101,0)").s().p("A5zZAMAAAgx/MAznAAAMAAAAx/g");
	this.shape_69.setTransform(-20.175,-72.275);

	this.shape_70 = new cjs.Shape();
	this.shape_70.graphics.f("rgba(255,200,107,0)").s().p("A5zYFMAAAgwJMAznAAAMAAAAwJg");
	this.shape_70.setTransform(-20.175,-72.375);

	this.shape_71 = new cjs.Shape();
	this.shape_71.graphics.f("rgba(255,203,113,0)").s().p("A5zXKMAAAguTMAznAAAMAAAAuTg");
	this.shape_71.setTransform(-20.175,-72.475);

	this.shape_72 = new cjs.Shape();
	this.shape_72.graphics.f("rgba(255,205,119,0)").s().p("A5zWPMAAAgsdMAznAAAMAAAAsdg");
	this.shape_72.setTransform(-20.175,-72.55);

	this.shape_73 = new cjs.Shape();
	this.shape_73.graphics.f("rgba(255,207,125,0)").s().p("A5zVUMAAAgqnMAznAAAMAAAAqng");
	this.shape_73.setTransform(-20.175,-72.65);

	this.shape_74 = new cjs.Shape();
	this.shape_74.graphics.f("rgba(255,209,131,0)").s().p("A5zUZMAAAgoxMAznAAAMAAAAoxg");
	this.shape_74.setTransform(-20.175,-72.75);

	this.shape_75 = new cjs.Shape();
	this.shape_75.graphics.f("rgba(255,211,137,0)").s().p("A5zTeMAAAgm7MAznAAAMAAAAm7g");
	this.shape_75.setTransform(-20.175,-72.85);

	this.shape_76 = new cjs.Shape();
	this.shape_76.graphics.f("rgba(255,213,143,0)").s().p("A5zSjMAAAglFMAznAAAMAAAAlFg");
	this.shape_76.setTransform(-20.175,-72.925);

	this.shape_77 = new cjs.Shape();
	this.shape_77.graphics.f("rgba(255,216,149,0)").s().p("A5zRoMAAAgjPMAznAAAMAAAAjPg");
	this.shape_77.setTransform(-20.175,-73.025);

	this.shape_78 = new cjs.Shape();
	this.shape_78.graphics.f("rgba(255,218,155,0)").s().p("A5zQtMAAAghZMAznAAAMAAAAhZg");
	this.shape_78.setTransform(-20.175,-73.125);

	this.shape_79 = new cjs.Shape();
	this.shape_79.graphics.f("rgba(255,220,160,0)").s().p("A5zPyIAA/jMAznAAAIAAfjg");
	this.shape_79.setTransform(-20.175,-73.2);

	this.shape_80 = new cjs.Shape();
	this.shape_80.graphics.f("rgba(255,222,166,0)").s().p("A5zO4IAA9vMAznAAAIAAdvg");
	this.shape_80.setTransform(-20.175,-73.3);

	this.shape_81 = new cjs.Shape();
	this.shape_81.graphics.f("rgba(255,224,172,0)").s().p("A5zN8IAA73MAznAAAIAAb3g");
	this.shape_81.setTransform(-20.175,-73.4);

	this.shape_82 = new cjs.Shape();
	this.shape_82.graphics.f("rgba(255,227,178,0)").s().p("A5zNCIAA6DMAznAAAIAAaDg");
	this.shape_82.setTransform(-20.175,-73.475);

	this.shape_83 = new cjs.Shape();
	this.shape_83.graphics.f("rgba(255,229,184,0)").s().p("A5zMHIAA4NMAznAAAIAAYNg");
	this.shape_83.setTransform(-20.175,-73.575);

	this.shape_84 = new cjs.Shape();
	this.shape_84.graphics.f("rgba(255,231,190,0)").s().p("A5zLMIAA2XMAznAAAIAAWXg");
	this.shape_84.setTransform(-20.175,-73.675);

	this.shape_85 = new cjs.Shape();
	this.shape_85.graphics.f("rgba(255,233,196,0)").s().p("A5zKRIAA0hMAznAAAIAAUhg");
	this.shape_85.setTransform(-20.175,-73.775);

	this.shape_86 = new cjs.Shape();
	this.shape_86.graphics.f("rgba(255,235,202,0)").s().p("A5zJWIAAyrMAznAAAIAASrg");
	this.shape_86.setTransform(-20.175,-73.875);

	this.shape_87 = new cjs.Shape();
	this.shape_87.graphics.f("rgba(255,238,208,0)").s().p("A5zIbIAAw1MAznAAAIAAQ1g");
	this.shape_87.setTransform(-20.175,-73.975);

	this.shape_88 = new cjs.Shape();
	this.shape_88.graphics.f("rgba(255,240,214,0)").s().p("A5zHgIAAvAMAznAAAIAAPAg");
	this.shape_88.setTransform(-20.175,-74.05);

	this.shape_89 = new cjs.Shape();
	this.shape_89.graphics.f("rgba(255,242,220,0)").s().p("A5zGlIAAtJMAznAAAIAANJg");
	this.shape_89.setTransform(-20.175,-74.15);

	this.shape_90 = new cjs.Shape();
	this.shape_90.graphics.f("rgba(255,244,225,0)").s().p("A5zFrIAArVMAznAAAIAALVg");
	this.shape_90.setTransform(-20.175,-74.25);

	this.shape_91 = new cjs.Shape();
	this.shape_91.graphics.f("rgba(255,246,231,0)").s().p("A5zEwIAApfMAznAAAIAAJfg");
	this.shape_91.setTransform(-20.175,-74.325);

	this.shape_92 = new cjs.Shape();
	this.shape_92.graphics.f("rgba(255,248,237,0)").s().p("A5zD1IAAnpMAznAAAIAAHpg");
	this.shape_92.setTransform(-20.175,-74.425);

	this.shape_93 = new cjs.Shape();
	this.shape_93.graphics.f("rgba(255,251,243,0)").s().p("A5zC6IAAlzMAznAAAIAAFzg");
	this.shape_93.setTransform(-20.175,-74.525);

	this.shape_94 = new cjs.Shape();
	this.shape_94.graphics.f("rgba(255,253,249,0)").s().p("A5zB/IAAj9MAznAAAIAAD9g");
	this.shape_94.setTransform(-20.175,-74.6);

	this.shape_95 = new cjs.Shape();
	this.shape_95.graphics.f("rgba(255,255,255,0)").s().p("A5zBEIAAiHMAznAAAIAACHg");
	this.shape_95.setTransform(-20.175,-74.7);

	this.shape_96 = new cjs.Shape();
	this.shape_96.graphics.f("rgba(255,232,192,0.082)").s().p("A5zK9IAA15MAznAAAIAAV5g");
	this.shape_96.setTransform(-20.175,-73.675);

	this.shape_97 = new cjs.Shape();
	this.shape_97.graphics.f("rgba(255,208,128,0.165)").s().p("A5zU3MAAAgptMAznAAAMAAAAptg");
	this.shape_97.setTransform(-20.175,-72.7);

	this.shape_98 = new cjs.Shape();
	this.shape_98.graphics.f("rgba(255,185,65,0.247)").s().p("A5zewMAAAg9fMAznAAAMAAAA9fg");
	this.shape_98.setTransform(-20.175,-71.675);

	this.shape_99 = new cjs.Shape();
	this.shape_99.graphics.f("rgba(255,161,1,0.263)").s().p("EgZzAgvMAAAhBdMAznAAAMAAABBdg");
	this.shape_99.setTransform(-20.175,-71.5);

	this.shape_100 = new cjs.Shape();
	this.shape_100.graphics.f("rgba(255,161,1,0.196)").s().p("A5zY0MAAAgxnMAznAAAMAAAAxng");
	this.shape_100.setTransform(-20.175,-72.3);

	this.shape_101 = new cjs.Shape();
	this.shape_101.graphics.f("rgba(255,161,1,0.133)").s().p("A5zQ5MAAAghxMAznAAAMAAAAhxg");
	this.shape_101.setTransform(-20.175,-73.1);

	this.shape_102 = new cjs.Shape();
	this.shape_102.graphics.f("rgba(255,161,1,0.067)").s().p("A5zI+IAAx7MAznAAAIAAR7g");
	this.shape_102.setTransform(-20.175,-73.9);

	this.shape_103 = new cjs.Shape();
	this.shape_103.graphics.f("rgba(255,161,1,0)").s().p("A5zBEIAAiHMAznAAAIAACHg");
	this.shape_103.setTransform(-20.175,-74.7);

	this.shape_104 = new cjs.Shape();
	this.shape_104.graphics.f("rgba(255,161,1,0.067)").s().p("A5pI+IAAx7MAzTAAAIAAR7g");
	this.shape_104.setTransform(-21.175,-73.7);

	this.shape_105 = new cjs.Shape();
	this.shape_105.graphics.f("rgba(255,161,1,0.133)").s().p("A5fQ5MAAAghxMAy/AAAMAAAAhxg");
	this.shape_105.setTransform(-22.175,-72.7);

	this.shape_106 = new cjs.Shape();
	this.shape_106.graphics.f("rgba(255,161,1,0.196)").s().p("A5VY0MAAAgxnMAyrAAAMAAAAxng");
	this.shape_106.setTransform(-23.225,-71.7);

	this.shape_107 = new cjs.Shape();
	this.shape_107.graphics.f("rgba(255,161,1,0.263)").s().p("EgZLAgvMAAAhBdMAyXAAAMAAABBdg");
	this.shape_107.setTransform(-24.225,-70.7);

	this.timeline.addTween(cjs.Tween.get({}).to({state:[{t:this.shape}]}).to({state:[{t:this.shape_1}]},13).to({state:[]},1).to({state:[{t:this.shape_2}]},163).to({state:[{t:this.shape_3}]},1).to({state:[{t:this.shape_4}]},1).to({state:[{t:this.shape_5}]},1).to({state:[{t:this.shape_6}]},1).to({state:[{t:this.shape_7}]},1).to({state:[{t:this.shape_8}]},1).to({state:[{t:this.shape_9}]},1).to({state:[{t:this.shape_10}]},1).to({state:[{t:this.shape_11}]},1).to({state:[{t:this.shape_12}]},1).to({state:[{t:this.shape_13}]},1).to({state:[{t:this.shape_1}]},6).to({state:[{t:this.shape_13}]},8).to({state:[{t:this.shape_14,p:{y:-70}}]},1).to({state:[{t:this.shape_15,p:{y:-70.3}}]},1).to({state:[{t:this.shape_16,p:{y:-70.65}}]},1).to({state:[{t:this.shape_17,p:{y:-70.95}}]},1).to({state:[{t:this.shape_18,p:{y:-71.25}}]},1).to({state:[{t:this.shape_19,p:{y:-71.55}}]},1).to({state:[{t:this.shape_20,p:{y:-71.9}}]},1).to({state:[{t:this.shape_21,p:{y:-72.2}}]},1).to({state:[{t:this.shape_22,p:{y:-72.5}}]},1).to({state:[{t:this.shape_23,p:{y:-72.8}}]},1).to({state:[{t:this.shape_24,p:{y:-73.15}}]},1).to({state:[{t:this.shape_25,p:{y:-73.45}}]},1).to({state:[{t:this.shape_26,p:{y:-73.75}}]},1).to({state:[{t:this.shape_27,p:{y:-74.05}}]},1).to({state:[{t:this.shape_28,p:{y:-74.4}}]},1).to({state:[{t:this.shape_29}]},1).to({state:[{t:this.shape_29}]},149).to({state:[{t:this.shape_30,p:{y:-70.15}}]},1).to({state:[{t:this.shape_31}]},1).to({state:[{t:this.shape_32}]},1).to({state:[{t:this.shape_33}]},1).to({state:[{t:this.shape_34}]},1).to({state:[{t:this.shape_35}]},1).to({state:[{t:this.shape_19,p:{y:-72.9}}]},1).to({state:[{t:this.shape_36}]},1).to({state:[{t:this.shape_37}]},1).to({state:[{t:this.shape_38,p:{y:-74.25}}]},1).to({state:[{t:this.shape_13}]},1).to({state:[{t:this.shape_13}]},14).to({state:[{t:this.shape_39}]},1).to({state:[{t:this.shape_14,p:{y:-69.7}}]},1).to({state:[{t:this.shape_38,p:{y:-69.7}}]},1).to({state:[{t:this.shape_15,p:{y:-69.7}}]},1).to({state:[{t:this.shape_40}]},1).to({state:[{t:this.shape_16,p:{y:-69.7}}]},1).to({state:[{t:this.shape_41}]},1).to({state:[{t:this.shape_17,p:{y:-69.7}}]},1).to({state:[{t:this.shape_42}]},1).to({state:[{t:this.shape_18,p:{y:-69.7}}]},1).to({state:[{t:this.shape_43}]},1).to({state:[{t:this.shape_19,p:{y:-69.7}}]},1).to({state:[{t:this.shape_44}]},1).to({state:[{t:this.shape_20,p:{y:-69.7}}]},1).to({state:[{t:this.shape_45}]},1).to({state:[{t:this.shape_21,p:{y:-69.7}}]},1).to({state:[{t:this.shape_46}]},1).to({state:[{t:this.shape_22,p:{y:-69.7}}]},1).to({state:[{t:this.shape_47}]},1).to({state:[{t:this.shape_23,p:{y:-69.7}}]},1).to({state:[{t:this.shape_48}]},1).to({state:[{t:this.shape_24,p:{y:-69.7}}]},1).to({state:[{t:this.shape_49}]},1).to({state:[{t:this.shape_25,p:{y:-69.7}}]},1).to({state:[{t:this.shape_50}]},1).to({state:[{t:this.shape_26,p:{y:-69.7}}]},1).to({state:[{t:this.shape_51}]},1).to({state:[{t:this.shape_27,p:{y:-69.7}}]},1).to({state:[{t:this.shape_30,p:{y:-69.7}}]},1).to({state:[{t:this.shape_28,p:{y:-69.7}}]},1).to({state:[{t:this.shape_52}]},1).to({state:[{t:this.shape_29}]},1).to({state:[{t:this.shape_29}]},1).to({state:[{t:this.shape_29}]},1).to({state:[{t:this.shape_53}]},1).to({state:[{t:this.shape_54}]},1).to({state:[{t:this.shape_55}]},1).to({state:[{t:this.shape_56}]},1).to({state:[{t:this.shape_57}]},1).to({state:[{t:this.shape_58}]},1).to({state:[{t:this.shape_59}]},1).to({state:[{t:this.shape_60}]},1).to({state:[{t:this.shape_61}]},1).to({state:[{t:this.shape_62}]},1).to({state:[{t:this.shape_63}]},1).to({state:[{t:this.shape_64}]},1).to({state:[{t:this.shape_65}]},1).to({state:[{t:this.shape_66}]},1).to({state:[{t:this.shape_67}]},1).to({state:[{t:this.shape_68}]},1).to({state:[{t:this.shape_69}]},1).to({state:[{t:this.shape_70}]},1).to({state:[{t:this.shape_71}]},1).to({state:[{t:this.shape_72}]},1).to({state:[{t:this.shape_73}]},1).to({state:[{t:this.shape_74}]},1).to({state:[{t:this.shape_75}]},1).to({state:[{t:this.shape_76}]},1).to({state:[{t:this.shape_77}]},1).to({state:[{t:this.shape_78}]},1).to({state:[{t:this.shape_79}]},1).to({state:[{t:this.shape_80}]},1).to({state:[{t:this.shape_81}]},1).to({state:[{t:this.shape_82}]},1).to({state:[{t:this.shape_83}]},1).to({state:[{t:this.shape_84}]},1).to({state:[{t:this.shape_85}]},1).to({state:[{t:this.shape_86}]},1).to({state:[{t:this.shape_87}]},1).to({state:[{t:this.shape_88}]},1).to({state:[{t:this.shape_89}]},1).to({state:[{t:this.shape_90}]},1).to({state:[{t:this.shape_91}]},1).to({state:[{t:this.shape_92}]},1).to({state:[{t:this.shape_93}]},1).to({state:[{t:this.shape_94}]},1).to({state:[{t:this.shape_95}]},1).to({state:[{t:this.shape_96}]},1).to({state:[{t:this.shape_97}]},1).to({state:[{t:this.shape_98}]},1).to({state:[{t:this.shape_13}]},1).to({state:[{t:this.shape_99}]},1).to({state:[{t:this.shape_100}]},1).to({state:[{t:this.shape_101}]},1).to({state:[{t:this.shape_102}]},1).to({state:[{t:this.shape_103}]},1).to({state:[{t:this.shape_104}]},1).to({state:[{t:this.shape_105}]},1).to({state:[{t:this.shape_106}]},1).to({state:[{t:this.shape_107}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).to({state:[{t:this.shape_1}]},1).wait(1));
	this.timeline.addTween(cjs.Tween.get(this.shape_1).wait(13).to({_off:false},0).to({_off:true},1).wait(180).to({_off:false,x:-24.225,y:-74.7},0).to({_off:true},8).wait(281).to({_off:false,x:-25.225,y:-69.7},0).wait(191));
	this.timeline.addTween(cjs.Tween.get(this.shape_13).wait(188).to({_off:false},0).to({_off:true},6).wait(8).to({_off:false,y:-69.7},0).to({_off:true},1).wait(175).to({_off:false,y:-74.7},0).wait(14).to({y:-69.7},0).to({_off:true},1).wait(80).to({_off:false,y:-70.7},0).to({_off:true},1).wait(200));
	this.timeline.addTween(cjs.Tween.get(this.shape_29).wait(218).to({_off:false},0).wait(149).to({y:-69.7},0).to({_off:true},1).wait(56).to({_off:false},0).wait(1).to({y:-70.2},0).wait(1).to({y:-70.7},0).to({_off:true},1).wait(247));

	// tapa_text
	this.shape_108 = new cjs.Shape();
	this.shape_108.graphics.f("rgba(255,255,255,0)").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_108.setTransform(-594.875,181.275);

	this.shape_109 = new cjs.Shape();
	this.shape_109.graphics.f("rgba(255,255,255,0.082)").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_109.setTransform(-594.875,179.525);

	this.shape_110 = new cjs.Shape();
	this.shape_110.graphics.f("rgba(255,255,255,0.169)").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_110.setTransform(-594.875,179.775);

	this.shape_111 = new cjs.Shape();
	this.shape_111.graphics.f("rgba(255,255,255,0.251)").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_111.setTransform(-594.875,180.025);

	this.shape_112 = new cjs.Shape();
	this.shape_112.graphics.f("rgba(255,255,255,0.333)").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_112.setTransform(-594.875,180.275);
	this.shape_112._off = true;

	this.shape_113 = new cjs.Shape();
	this.shape_113.graphics.f("rgba(255,255,255,0.416)").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_113.setTransform(-594.875,180.525);

	this.shape_114 = new cjs.Shape();
	this.shape_114.graphics.f("rgba(255,255,255,0.502)").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_114.setTransform(-594.875,180.775);

	this.shape_115 = new cjs.Shape();
	this.shape_115.graphics.f("rgba(255,255,255,0.584)").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_115.setTransform(-594.875,181.025);

	this.shape_116 = new cjs.Shape();
	this.shape_116.graphics.f("rgba(255,255,255,0.667)").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_116.setTransform(-594.875,181.275);
	this.shape_116._off = true;

	this.shape_117 = new cjs.Shape();
	this.shape_117.graphics.f("rgba(255,255,255,0.749)").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_117.setTransform(-594.875,181.525);

	this.shape_118 = new cjs.Shape();
	this.shape_118.graphics.f("rgba(255,255,255,0.831)").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_118.setTransform(-594.875,181.775);

	this.shape_119 = new cjs.Shape();
	this.shape_119.graphics.f("rgba(255,255,255,0.918)").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_119.setTransform(-594.875,182.025);

	this.shape_120 = new cjs.Shape();
	this.shape_120.graphics.f("#FFFFFF").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_120.setTransform(-594.875,182.275);
	this.shape_120._off = true;

	this.shape_121 = new cjs.Shape();
	this.shape_121.graphics.f("rgba(255,255,255,0.89)").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_121.setTransform(-594.875,182.275);

	this.shape_122 = new cjs.Shape();
	this.shape_122.graphics.f("rgba(255,255,255,0.776)").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_122.setTransform(-594.875,182.275);

	this.shape_123 = new cjs.Shape();
	this.shape_123.graphics.f("rgba(255,255,255,0.557)").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_123.setTransform(-594.875,182.275);

	this.shape_124 = new cjs.Shape();
	this.shape_124.graphics.f("rgba(255,255,255,0.443)").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_124.setTransform(-594.875,182.275);

	this.shape_125 = new cjs.Shape();
	this.shape_125.graphics.f("rgba(255,255,255,0.224)").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_125.setTransform(-594.875,182.275);

	this.shape_126 = new cjs.Shape();
	this.shape_126.graphics.f("rgba(255,255,255,0.11)").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_126.setTransform(-594.875,182.275);

	this.shape_127 = new cjs.Shape();
	this.shape_127.graphics.f("rgba(255,255,255,0.945)").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_127.setTransform(-594.875,182.275);

	this.shape_128 = new cjs.Shape();
	this.shape_128.graphics.f("rgba(255,255,255,0.722)").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_128.setTransform(-594.875,182.275);

	this.shape_129 = new cjs.Shape();
	this.shape_129.graphics.f("rgba(255,255,255,0.612)").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_129.setTransform(-594.875,182.275);

	this.shape_130 = new cjs.Shape();
	this.shape_130.graphics.f("rgba(255,255,255,0.388)").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_130.setTransform(-594.875,182.275);

	this.shape_131 = new cjs.Shape();
	this.shape_131.graphics.f("rgba(255,255,255,0.278)").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_131.setTransform(-594.875,182.275);

	this.shape_132 = new cjs.Shape();
	this.shape_132.graphics.f("rgba(255,255,255,0.055)").s().p("Eg83AMNIAA4ZMB5vAAAIAAYZg");
	this.shape_132.setTransform(-594.875,182.275);

	this.timeline.addTween(cjs.Tween.get({}).to({state:[{t:this.shape_108}]}).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_109}]},1).to({state:[{t:this.shape_110,p:{y:179.775}}]},1).to({state:[{t:this.shape_111}]},1).to({state:[{t:this.shape_112}]},1).to({state:[{t:this.shape_113}]},1).to({state:[{t:this.shape_114,p:{y:180.775}}]},1).to({state:[{t:this.shape_115}]},1).to({state:[{t:this.shape_116}]},1).to({state:[{t:this.shape_117}]},1).to({state:[{t:this.shape_118,p:{y:181.775}}]},1).to({state:[{t:this.shape_119}]},1).to({state:[{t:this.shape_120}]},1).to({state:[{t:this.shape_120}]},147).to({state:[{t:this.shape_121}]},1).to({state:[{t:this.shape_122}]},1).to({state:[{t:this.shape_116}]},1).to({state:[{t:this.shape_123}]},1).to({state:[{t:this.shape_124}]},1).to({state:[{t:this.shape_112}]},1).to({state:[{t:this.shape_125}]},1).to({state:[{t:this.shape_126}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},17).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_109}]},1).to({state:[{t:this.shape_110,p:{y:179.775}}]},1).to({state:[{t:this.shape_111}]},1).to({state:[{t:this.shape_112}]},1).to({state:[{t:this.shape_113}]},1).to({state:[{t:this.shape_114,p:{y:180.775}}]},1).to({state:[{t:this.shape_115}]},1).to({state:[{t:this.shape_116}]},1).to({state:[{t:this.shape_117}]},1).to({state:[{t:this.shape_118,p:{y:181.775}}]},1).to({state:[{t:this.shape_119}]},1).to({state:[{t:this.shape_120}]},1).to({state:[{t:this.shape_120}]},145).to({state:[{t:this.shape_121}]},1).to({state:[{t:this.shape_122}]},1).to({state:[{t:this.shape_116}]},1).to({state:[{t:this.shape_123}]},1).to({state:[{t:this.shape_124}]},1).to({state:[{t:this.shape_112}]},1).to({state:[{t:this.shape_125}]},1).to({state:[{t:this.shape_126}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},17).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_108}]},1).to({state:[{t:this.shape_109}]},1).to({state:[{t:this.shape_110,p:{y:179.775}}]},1).to({state:[{t:this.shape_111}]},1).to({state:[{t:this.shape_112}]},1).to({state:[{t:this.shape_113}]},1).to({state:[{t:this.shape_114,p:{y:180.775}}]},1).to({state:[{t:this.shape_115}]},1).to({state:[{t:this.shape_116}]},1).to({state:[{t:this.shape_117}]},1).to({state:[{t:this.shape_118,p:{y:181.775}}]},1).to({state:[{t:this.shape_119}]},1).to({state:[{t:this.shape_120}]},1).to({state:[{t:this.shape_120}]},19).to({state:[{t:this.shape_127}]},1).to({state:[{t:this.shape_121}]},1).to({state:[{t:this.shape_118,p:{y:182.275}}]},1).to({state:[{t:this.shape_122}]},1).to({state:[{t:this.shape_128}]},1).to({state:[{t:this.shape_116}]},1).to({state:[{t:this.shape_129}]},1).to({state:[{t:this.shape_123}]},1).to({state:[{t:this.shape_114,p:{y:182.275}}]},1).to({state:[{t:this.shape_124}]},1).to({state:[{t:this.shape_130}]},1).to({state:[{t:this.shape_112}]},1).to({state:[{t:this.shape_131}]},1).to({state:[{t:this.shape_125}]},1).to({state:[{t:this.shape_110,p:{y:182.275}}]},1).to({state:[{t:this.shape_126}]},1).to({state:[{t:this.shape_132}]},1).to({state:[{t:this.shape_108}]},1).wait(230));
	this.timeline.addTween(cjs.Tween.get(this.shape_108).wait(1).to({y:181.075},0).wait(1).to({y:180.825},0).wait(1).to({y:180.625},0).wait(1).to({y:180.375},0).wait(1).to({y:180.175},0).wait(1).to({y:179.925},0).wait(1).to({y:179.725},0).wait(1).to({y:179.475},0).wait(1).to({y:179.275},0).to({_off:true},1).wait(167).to({_off:false,y:182.275},0).wait(17).to({y:181.275},0).wait(1).to({y:181.075},0).wait(1).to({y:180.825},0).wait(1).to({y:180.625},0).wait(1).to({y:180.375},0).wait(1).to({y:180.175},0).wait(1).to({y:179.925},0).wait(1).to({y:179.725},0).wait(1).to({y:179.475},0).wait(1).to({y:179.275},0).to({_off:true},1).wait(165).to({_off:false,y:182.275},0).wait(17).to({y:181.275},0).wait(1).to({y:181.075},0).wait(1).to({y:180.825},0).wait(1).to({y:180.625},0).wait(1).to({y:180.375},0).wait(1).to({y:180.175},0).wait(1).to({y:179.925},0).wait(1).to({y:179.725},0).wait(1).to({y:179.475},0).wait(1).to({y:179.275},0).to({_off:true},1).wait(48).to({_off:false,y:182.275},0).wait(230));
	this.timeline.addTween(cjs.Tween.get(this.shape_112).wait(13).to({_off:false},0).to({_off:true},1).wait(160).to({_off:false,y:182.275},0).to({_off:true},1).wait(32).to({_off:false,y:180.275},0).to({_off:true},1).wait(158).to({_off:false,y:182.275},0).to({_off:true},1).wait(32).to({_off:false,y:180.275},0).to({_off:true},1).wait(38).to({_off:false,y:182.275},0).to({_off:true},1).wait(235));
	this.timeline.addTween(cjs.Tween.get(this.shape_116).wait(17).to({_off:false},0).to({_off:true},1).wait(153).to({_off:false,y:182.275},0).to({_off:true},1).wait(39).to({_off:false,y:181.275},0).to({_off:true},1).wait(151).to({_off:false,y:182.275},0).to({_off:true},1).wait(39).to({_off:false,y:181.275},0).to({_off:true},1).wait(28).to({_off:false,y:182.275},0).to({_off:true},1).wait(241));
	this.timeline.addTween(cjs.Tween.get(this.shape_120).wait(21).to({_off:false},0).wait(147).to({_off:true},1).wait(46).to({_off:false},0).wait(145).to({_off:true},1).wait(46).to({_off:false},0).wait(19).to({_off:true},1).wait(247));

	// textos
	this.text_1 = new cjs.Text("Haz click sobre el play y ¡empieza la partida!", "normal 400 15px 'Inter'", "#FFA101");
	this.text_1.textAlign = "right";
	this.text_1.lineHeight = 22;
	this.text_1.lineWidth = 749;
	this.text_1.parent = this;
	this.text_1.setTransform(-218.8,230.75);
	if(!lib.properties.webfonts['Inter']) {
		lib.webFontTxtInst['Inter'] = lib.webFontTxtInst['Inter'] || [];
		lib.webFontTxtInst['Inter'].push(this.text_1);
	}

	this.text_2 = new cjs.Text("Existen muchos motivos para visitar Balears. Pasar unas vacaciones frente al mar, realizar cicloturismo, hacer negocios, practicar el golf o un deporte náutico, asistir a un congreso internacional, pasear entre cultura y tradiciones, estirarse al sol… Ahora bien ¿qué provoca la creación de una experiencia turística como esta en nuestro tejido productivo? Veamos que ocurre cuando un turista nos formula una demanda por valor de 1 euro… ", "normal 400 15px 'Inter'", "#444444");
	this.text_2.lineHeight = 22;
	this.text_2.lineWidth = 747;
	this.text_2.parent = this;
	this.text_2.setTransform(-966.4,105.8);
	if(!lib.properties.webfonts['Inter']) {
		lib.webFontTxtInst['Inter'] = lib.webFontTxtInst['Inter'] || [];
		lib.webFontTxtInst['Inter'].push(this.text_2);
	}

	this.timeline.addTween(cjs.Tween.get({}).to({state:[{t:this.text_2,p:{text:"Existen muchos motivos para visitar Balears. Pasar unas vacaciones frente al mar, realizar cicloturismo, hacer negocios, practicar el golf o un deporte náutico, asistir a un congreso internacional, pasear entre cultura y tradiciones, estirarse al sol… Ahora bien ¿qué provoca la creación de una experiencia turística como esta en nuestro tejido productivo? Veamos que ocurre cuando un turista nos formula una demanda por valor de 1 euro… "}},{t:this.text_1,p:{lineHeight:22.15,x:-218.8,y:230.75,text:"Haz click sobre el play y ¡empieza la partida!"}}]}).to({state:[{t:this.text_2,p:{text:"Existen muchos motivos para visitar Balears. Pasar unas vacaciones frente al mar, realizar cicloturismo, hacer negocios, practicar el golf o un deporte náutico, asistir a un congreso internacional, pasear entre cultura y tradiciones, estirarse al sol… Ahora bien ¿qué provoca la creación de una experiencia turística como esta en nuestro tejido productivo? Veamos que ocurre cuando un turista nos formula una demanda por valor de 1 euro… "}},{t:this.text_1,p:{lineHeight:28.6,x:-218.8,y:230.75,text:"Haz click sobre el play y ¡empieza la partida!"}}]},1).to({state:[]},166).to({state:[{t:this.text_2,p:{text:"Entra 1 euro de demanda turística y 44 de las 69 ramas de nuestra estructura se ponen a producir. Entre estas están, por supuesto, las que asociamos habitualmente al ‘sector turístico’ –como transporte, alojamiento, agencias de viajes, etc.–, pero estas son tan solo una docena. Además, entran en juego otras 17 ramas de los servicios, 13 de la industria y las 2 del primario. Todas ellas producen por valor equivalente a casi una quinta parte de la producción anual del archipiélago. Pero nuestro tejido no se para aquí…"}},{t:this.text_1,p:{lineHeight:28.6,x:-217.55,y:235.85,text:"Vuelve a hacer click sobre el play y ¡continúa la partida!"}}]},1).to({state:[{t:this.text_2,p:{text:"Entra 1 euro de demanda turística y 44 de las 69 ramas de nuestra estructura se ponen a producir. Entre estas están, por supuesto, las que asociamos habitualmente al ‘sector turístico’ –como transporte, alojamiento, agencias de viajes, etc.–, pero estas son tan solo una docena. Además, entran en juego otras 17 ramas de los servicios, 13 de la industria y las 2 del primario. Todas ellas producen por valor equivalente a casi una quinta parte de la producción anual del archipiélago. Pero nuestro tejido no se para aquí…"}},{t:this.text_1,p:{lineHeight:22.15,x:-217.55,y:235.85,text:"Vuelve a hacer click sobre el play y ¡continúa la partida!"}}]},181).to({state:[{t:this.text_2,p:{text:"Entra 1 euro de demanda turística y 44 de las 69 ramas de nuestra estructura se ponen a producir. Entre estas están, por supuesto, las que asociamos habitualmente al ‘sector turístico’ –como transporte, alojamiento, agencias de viajes, etc.–, pero estas son tan solo una docena. Además, entran en juego otras 17 ramas de los servicios, 13 de la industria y las 2 del primario. Todas ellas producen por valor equivalente a casi una quinta parte de la producción anual del archipiélago. Pero nuestro tejido no se para aquí…"}},{t:this.text_1,p:{lineHeight:22.15,x:-217.55,y:235.85,text:"Vuelve a hacer click sobre el play y ¡continúa la partida!"}}]},4).to({state:[{t:this.text_2,p:{text:"Entra 1 euro de demanda turística y 44 de las 69 ramas de nuestra estructura se ponen a producir. Entre estas están, por supuesto, las que asociamos habitualmente al ‘sector turístico’ –como transporte, alojamiento, agencias de viajes, etc.–, pero estas son tan solo una docena. Además, entran en juego otras 17 ramas de los servicios, 13 de la industria y las 2 del primario. Todas ellas producen por valor equivalente a casi una quinta parte de la producción anual del archipiélago. Pero nuestro tejido no se para aquí…"}},{t:this.text_1,p:{lineHeight:22.15,x:-217.55,y:235.85,text:"Vuelve a hacer click sobre el play y ¡continúa la partida!"}}]},4).to({state:[{t:this.text_2,p:{text:"Y es que las ramas que satisfacen directamente la demanda turística necesitan aprovisionarse para producir. Algunos bienes y servicios se importan del resto del mundo, pero otros se producen aquí, en el archipiélago. Así que, de rebote, se ponen en marcha 22 ramas productivas más, de modo que ya son 66 las ramas que activan parte de su producción para dar respuesta a las necesidades de nuestros visitantes. Y la producción generada equivale al 28,7% de la producción anual balear. Aunque la partida no ha terminado…"}},{t:this.text_1,p:{lineHeight:22.15,x:-217.55,y:235.85,text:"Haz click por últlima vez sobre el play y ¡exprime la partida!"}}]},3).to({state:[{t:this.text_2,p:{text:"Toda la producción orientada hasta este momento a satisfacer la demanda turística ha generado rentas que remuneran el trabajo y el capital utilizado. Unas rentas que dan pie a más demanda y estimulan, por tanto, más producción. Así, actores de todas las especializaciones hemos jugado la partida hasta sumar el 43,6% de la producción anual del archipiélago. De hecho, entre todos, somos capaces de convertir \n1 euro de la demanda que nos formula un turista en 2,27 euros de producción. ¡Fin de la partida!"}},{t:this.text_1,p:{lineHeight:22.15,x:-217.55,y:235.85,text:"[Si lo deseas, puedes iniciar de nuevo la partida] "}}]},64).to({state:[{t:this.text_2,p:{text:"Toda la producción orientada hasta este momento a satisfacer la demanda turística ha generado rentas que remuneran el trabajo y el capital utilizado. Unas rentas que dan pie a más demanda y estimulan, por tanto, más producción. Así, actores de todas las especializaciones hemos jugado la partida hasta sumar el 43,6% de la producción anual del archipiélago. De hecho, entre todos, somos capaces de convertir \n1 euro de la demanda que nos formula un turista en 2,27 euros de producción. ¡Fin de la partida!"}},{t:this.text_1,p:{lineHeight:22.15,x:-217.55,y:235.85,text:"[Si lo deseas, puedes iniciar de nuevo la partida] "}}]},57).wait(193));

	// Text_Nivell
	this.instance = new lib.CachedBmp_327();
	this.instance.setTransform(-359.55,-56.75,0.5,0.5);

	this.instance_1 = new lib.CachedBmp_328();
	this.instance_1.setTransform(-359.55,-56.75,0.5,0.5);

	this.instance_2 = new lib.CachedBmp_329();
	this.instance_2.setTransform(-359.55,-56.75,0.5,0.5);

	this.instance_3 = new lib.CachedBmp_330();
	this.instance_3.setTransform(-359.55,-56.75,0.5,0.5);

	this.instance_4 = new lib.CachedBmp_331();
	this.instance_4.setTransform(-359.55,-56.75,0.5,0.5);

	this.timeline.addTween(cjs.Tween.get({}).to({state:[]}).to({state:[{t:this.instance}]},170).to({state:[{t:this.instance_1}]},20).to({state:[{t:this.instance_2}]},174).to({state:[{t:this.instance_3}]},22).to({state:[{t:this.instance_4}]},50).wait(238));

	// SCORE
	this.text_3 = new cjs.Text("0,0", "normal 400 37px 'tk-address-sans-pro-condensed'", "#FFFFFF");
	this.text_3.textAlign = "center";
	this.text_3.lineHeight = 59;
	this.text_3.lineWidth = 67;
	this.text_3.parent = this;
	this.text_3.setTransform(-300.6,-13.9);
	if(!lib.properties.webfonts['tk-address-sans-pro-condensed']) {
		lib.webFontTxtInst['tk-address-sans-pro-condensed'] = lib.webFontTxtInst['tk-address-sans-pro-condensed'] || [];
		lib.webFontTxtInst['tk-address-sans-pro-condensed'].push(this.text_3);
	}

	this.text_4 = new cjs.Text("0,0", "normal 400 37px 'tk-address-sans-pro-condensed'", "#FFFFFF");
	this.text_4.textAlign = "center";
	this.text_4.lineHeight = 59;
	this.text_4.lineWidth = 67;
	this.text_4.parent = this;
	this.text_4.setTransform(-470.35,-13.9);
	if(!lib.properties.webfonts['tk-address-sans-pro-condensed']) {
		lib.webFontTxtInst['tk-address-sans-pro-condensed'] = lib.webFontTxtInst['tk-address-sans-pro-condensed'] || [];
		lib.webFontTxtInst['tk-address-sans-pro-condensed'].push(this.text_4);
	}

	this.text_5 = new cjs.Text("0,0", "normal 400 37px 'tk-address-sans-pro-condensed'", "#FFFFFF");
	this.text_5.textAlign = "center";
	this.text_5.lineHeight = 59;
	this.text_5.lineWidth = 67;
	this.text_5.parent = this;
	this.text_5.setTransform(-605,-13.9);
	if(!lib.properties.webfonts['tk-address-sans-pro-condensed']) {
		lib.webFontTxtInst['tk-address-sans-pro-condensed'] = lib.webFontTxtInst['tk-address-sans-pro-condensed'] || [];
		lib.webFontTxtInst['tk-address-sans-pro-condensed'].push(this.text_5);
	}

	this.text_6 = new cjs.Text("0,0", "normal 400 37px 'tk-address-sans-pro-condensed'", "#FFFFFF");
	this.text_6.textAlign = "center";
	this.text_6.lineHeight = 59;
	this.text_6.lineWidth = 67;
	this.text_6.parent = this;
	this.text_6.setTransform(-736.8,-13.9);
	if(!lib.properties.webfonts['tk-address-sans-pro-condensed']) {
		lib.webFontTxtInst['tk-address-sans-pro-condensed'] = lib.webFontTxtInst['tk-address-sans-pro-condensed'] || [];
		lib.webFontTxtInst['tk-address-sans-pro-condensed'].push(this.text_6);
	}

	this.text_7 = new cjs.Text("0,0", "normal 400 37px 'tk-address-sans-pro-condensed'", "#FFFFFF");
	this.text_7.textAlign = "center";
	this.text_7.lineHeight = 59;
	this.text_7.lineWidth = 67;
	this.text_7.parent = this;
	this.text_7.setTransform(-870.7,-13.9);
	if(!lib.properties.webfonts['tk-address-sans-pro-condensed']) {
		lib.webFontTxtInst['tk-address-sans-pro-condensed'] = lib.webFontTxtInst['tk-address-sans-pro-condensed'] || [];
		lib.webFontTxtInst['tk-address-sans-pro-condensed'].push(this.text_7);
	}

	this.text_8 = new cjs.Text("0", "normal 400 37px 'tk-address-sans-pro-condensed'", "#FFFFFF");
	this.text_8.textAlign = "center";
	this.text_8.lineHeight = 59;
	this.text_8.lineWidth = 30;
	this.text_8.parent = this;
	this.text_8.setTransform(-281.8,-167.95);
	if(!lib.properties.webfonts['tk-address-sans-pro-condensed']) {
		lib.webFontTxtInst['tk-address-sans-pro-condensed'] = lib.webFontTxtInst['tk-address-sans-pro-condensed'] || [];
		lib.webFontTxtInst['tk-address-sans-pro-condensed'].push(this.text_8);
	}

	this.text_9 = new cjs.Text("0", "normal 400 37px 'tk-address-sans-pro-condensed'", "#FFFFFF");
	this.text_9.textAlign = "center";
	this.text_9.lineHeight = 59;
	this.text_9.lineWidth = 30;
	this.text_9.parent = this;
	this.text_9.setTransform(-319.35,-167.95);
	if(!lib.properties.webfonts['tk-address-sans-pro-condensed']) {
		lib.webFontTxtInst['tk-address-sans-pro-condensed'] = lib.webFontTxtInst['tk-address-sans-pro-condensed'] || [];
		lib.webFontTxtInst['tk-address-sans-pro-condensed'].push(this.text_9);
	}

	this.text_10 = new cjs.Text("0", "normal 400 37px 'tk-address-sans-pro-condensed'", "#FFFFFF");
	this.text_10.textAlign = "center";
	this.text_10.lineHeight = 59;
	this.text_10.lineWidth = 30;
	this.text_10.parent = this;
	this.text_10.setTransform(-450.1,-167.95);
	if(!lib.properties.webfonts['tk-address-sans-pro-condensed']) {
		lib.webFontTxtInst['tk-address-sans-pro-condensed'] = lib.webFontTxtInst['tk-address-sans-pro-condensed'] || [];
		lib.webFontTxtInst['tk-address-sans-pro-condensed'].push(this.text_10);
	}

	this.text_11 = new cjs.Text("0", "normal 400 37px 'tk-address-sans-pro-condensed'", "#FFFFFF");
	this.text_11.textAlign = "center";
	this.text_11.lineHeight = 59;
	this.text_11.lineWidth = 30;
	this.text_11.parent = this;
	this.text_11.setTransform(-487.6,-167.95);
	if(!lib.properties.webfonts['tk-address-sans-pro-condensed']) {
		lib.webFontTxtInst['tk-address-sans-pro-condensed'] = lib.webFontTxtInst['tk-address-sans-pro-condensed'] || [];
		lib.webFontTxtInst['tk-address-sans-pro-condensed'].push(this.text_11);
	}

	this.text_12 = new cjs.Text("0", "normal 400 37px 'tk-address-sans-pro-condensed'", "#FFFFFF");
	this.text_12.textAlign = "center";
	this.text_12.lineHeight = 59;
	this.text_12.lineWidth = 30;
	this.text_12.parent = this;
	this.text_12.setTransform(-585.35,-167.95);
	if(!lib.properties.webfonts['tk-address-sans-pro-condensed']) {
		lib.webFontTxtInst['tk-address-sans-pro-condensed'] = lib.webFontTxtInst['tk-address-sans-pro-condensed'] || [];
		lib.webFontTxtInst['tk-address-sans-pro-condensed'].push(this.text_12);
	}

	this.text_13 = new cjs.Text("0", "normal 400 37px 'tk-address-sans-pro-condensed'", "#FFFFFF");
	this.text_13.textAlign = "center";
	this.text_13.lineHeight = 59;
	this.text_13.lineWidth = 30;
	this.text_13.parent = this;
	this.text_13.setTransform(-623.25,-168.55);
	if(!lib.properties.webfonts['tk-address-sans-pro-condensed']) {
		lib.webFontTxtInst['tk-address-sans-pro-condensed'] = lib.webFontTxtInst['tk-address-sans-pro-condensed'] || [];
		lib.webFontTxtInst['tk-address-sans-pro-condensed'].push(this.text_13);
	}

	this.text_14 = new cjs.Text("0", "normal 400 37px 'tk-address-sans-pro-condensed'", "#FFFFFF");
	this.text_14.textAlign = "center";
	this.text_14.lineHeight = 59;
	this.text_14.lineWidth = 30;
	this.text_14.parent = this;
	this.text_14.setTransform(-718.05,-167.95);
	if(!lib.properties.webfonts['tk-address-sans-pro-condensed']) {
		lib.webFontTxtInst['tk-address-sans-pro-condensed'] = lib.webFontTxtInst['tk-address-sans-pro-condensed'] || [];
		lib.webFontTxtInst['tk-address-sans-pro-condensed'].push(this.text_14);
	}

	this.text_15 = new cjs.Text("0", "normal 400 37px 'tk-address-sans-pro-condensed'", "#FFFFFF");
	this.text_15.textAlign = "center";
	this.text_15.lineHeight = 59;
	this.text_15.lineWidth = 30;
	this.text_15.parent = this;
	this.text_15.setTransform(-755.8,-167.95);
	if(!lib.properties.webfonts['tk-address-sans-pro-condensed']) {
		lib.webFontTxtInst['tk-address-sans-pro-condensed'] = lib.webFontTxtInst['tk-address-sans-pro-condensed'] || [];
		lib.webFontTxtInst['tk-address-sans-pro-condensed'].push(this.text_15);
	}

	this.text_16 = new cjs.Text("0", "normal 400 37px 'tk-address-sans-pro-condensed'", "#FFFFFF");
	this.text_16.textAlign = "center";
	this.text_16.lineHeight = 59;
	this.text_16.lineWidth = 29;
	this.text_16.parent = this;
	this.text_16.setTransform(-852.2,-167.95);
	if(!lib.properties.webfonts['tk-address-sans-pro-condensed']) {
		lib.webFontTxtInst['tk-address-sans-pro-condensed'] = lib.webFontTxtInst['tk-address-sans-pro-condensed'] || [];
		lib.webFontTxtInst['tk-address-sans-pro-condensed'].push(this.text_16);
	}

	this.text_17 = new cjs.Text("0", "normal 400 37px 'tk-address-sans-pro-condensed'", "#FFFFFF");
	this.text_17.textAlign = "center";
	this.text_17.lineHeight = 59;
	this.text_17.lineWidth = 30;
	this.text_17.parent = this;
	this.text_17.setTransform(-889.45,-167.95);
	if(!lib.properties.webfonts['tk-address-sans-pro-condensed']) {
		lib.webFontTxtInst['tk-address-sans-pro-condensed'] = lib.webFontTxtInst['tk-address-sans-pro-condensed'] || [];
		lib.webFontTxtInst['tk-address-sans-pro-condensed'].push(this.text_17);
	}

	this.instance_5 = new lib.CachedBmp_828();
	this.instance_5.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_6 = new lib.CachedBmp_829();
	this.instance_6.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_7 = new lib.CachedBmp_830();
	this.instance_7.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_8 = new lib.CachedBmp_831();
	this.instance_8.setTransform(-916.1,-110.15,0.5,0.5);

	this.instance_9 = new lib.CachedBmp_832();
	this.instance_9.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_10 = new lib.CachedBmp_833();
	this.instance_10.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_11 = new lib.CachedBmp_834();
	this.instance_11.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_12 = new lib.CachedBmp_835();
	this.instance_12.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_13 = new lib.CachedBmp_836();
	this.instance_13.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_14 = new lib.CachedBmp_837();
	this.instance_14.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_15 = new lib.CachedBmp_838();
	this.instance_15.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_16 = new lib.CachedBmp_839();
	this.instance_16.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_17 = new lib.CachedBmp_840();
	this.instance_17.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_18 = new lib.CachedBmp_841();
	this.instance_18.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_19 = new lib.CachedBmp_842();
	this.instance_19.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_20 = new lib.CachedBmp_843();
	this.instance_20.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_21 = new lib.CachedBmp_844();
	this.instance_21.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_22 = new lib.CachedBmp_845();
	this.instance_22.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_23 = new lib.CachedBmp_846();
	this.instance_23.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_24 = new lib.CachedBmp_847();
	this.instance_24.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_25 = new lib.CachedBmp_848();
	this.instance_25.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_26 = new lib.CachedBmp_849();
	this.instance_26.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_27 = new lib.CachedBmp_850();
	this.instance_27.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_28 = new lib.CachedBmp_851();
	this.instance_28.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_29 = new lib.CachedBmp_852();
	this.instance_29.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_30 = new lib.CachedBmp_853();
	this.instance_30.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_31 = new lib.CachedBmp_854();
	this.instance_31.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_32 = new lib.CachedBmp_855();
	this.instance_32.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_33 = new lib.CachedBmp_856();
	this.instance_33.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_34 = new lib.CachedBmp_857();
	this.instance_34.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_35 = new lib.CachedBmp_858();
	this.instance_35.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_36 = new lib.CachedBmp_859();
	this.instance_36.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_37 = new lib.CachedBmp_860();
	this.instance_37.setTransform(-916.1,-110.8,0.5,0.5);

	this.instance_38 = new lib.CachedBmp_861();
	this.instance_38.setTransform(-916.1,-110.8,0.5,0.5);

	this.timeline.addTween(cjs.Tween.get({}).to({state:[{t:this.instance_5},{t:this.text_17,p:{y:-167.95,lineHeight:59.45}},{t:this.text_16,p:{y:-167.95,text:"0"}},{t:this.text_15,p:{y:-167.95,text:"0"}},{t:this.text_14,p:{text:"0",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"0"}},{t:this.text_11,p:{y:-167.95,text:"0"}},{t:this.text_10,p:{y:-167.95,text:"0"}},{t:this.text_9,p:{x:-319.35,y:-167.95,text:"0"}},{t:this.text_8,p:{x:-281.8,y:-167.95,text:"0"}},{t:this.text_7,p:{y:-13.9,text:"0,0"}},{t:this.text_6,p:{text:"0,0",y:-13.9}},{t:this.text_5,p:{y:-13.9,text:"0,0"}},{t:this.text_4,p:{y:-13.9,text:"0,0"}},{t:this.text_3,p:{x:-300.6,y:-13.9,text:"0,0"}}]}).to({state:[{t:this.instance_6},{t:this.text_17,p:{y:-167.95,lineHeight:59.45}},{t:this.text_16,p:{y:-167.95,text:"0"}},{t:this.text_15,p:{y:-167.95,text:"0"}},{t:this.text_14,p:{text:"0",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"0"}},{t:this.text_11,p:{y:-167.95,text:"0"}},{t:this.text_10,p:{y:-167.95,text:"0"}},{t:this.text_9,p:{x:-318.85,y:-167.95,text:"0"}},{t:this.text_8,p:{x:-281.3,y:-167.95,text:"0"}},{t:this.text_7,p:{y:-13.9,text:"0,0"}},{t:this.text_6,p:{text:"0,0",y:-13.9}},{t:this.text_5,p:{y:-13.9,text:"0,0"}},{t:this.text_4,p:{y:-13.9,text:"0,0"}},{t:this.text_3,p:{x:-300.1,y:-13.9,text:"0,0"}}]},9).to({state:[{t:this.instance_7},{t:this.text_17,p:{y:-167.95,lineHeight:59.45}},{t:this.text_16,p:{y:-167.95,text:"0"}},{t:this.text_15,p:{y:-167.95,text:"0"}},{t:this.text_14,p:{text:"6",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"0"}},{t:this.text_11,p:{y:-167.95,text:"0"}},{t:this.text_10,p:{y:-167.95,text:"0"}},{t:this.text_9,p:{x:-319.35,y:-167.95,text:"0"}},{t:this.text_8,p:{x:-281.8,y:-167.95,text:"0"}},{t:this.text_7,p:{y:-13.9,text:"0,0"}},{t:this.text_6,p:{text:"0,0",y:-13.9}},{t:this.text_5,p:{y:-13.9,text:"0,0"}},{t:this.text_4,p:{y:-13.9,text:"0,0"}},{t:this.text_3,p:{x:-300.6,y:-13.9,text:"0,0"}}]},51).to({state:[{t:this.instance_8},{t:this.text_17,p:{y:-167.3,lineHeight:59.45}},{t:this.text_16,p:{y:-167.3,text:"0"}},{t:this.text_15,p:{y:-167.3,text:"0"}},{t:this.text_14,p:{text:"9",y:-167.3}},{t:this.text_13,p:{y:-167.9}},{t:this.text_12,p:{y:-167.3,text:"0"}},{t:this.text_11,p:{y:-167.3,text:"0"}},{t:this.text_10,p:{y:-167.3,text:"0"}},{t:this.text_9,p:{x:-319.35,y:-167.3,text:"0"}},{t:this.text_8,p:{x:-281.8,y:-167.3,text:"0"}},{t:this.text_7,p:{y:-13.9,text:"0,0"}},{t:this.text_6,p:{text:"0,6",y:-13.9}},{t:this.text_5,p:{y:-13.9,text:"0,0"}},{t:this.text_4,p:{y:-13.9,text:"0,0"}},{t:this.text_3,p:{x:-300.6,y:-14.5,text:"0,0"}}]},2).to({state:[{t:this.instance_9},{t:this.text_17,p:{y:-167.95,lineHeight:59.45}},{t:this.text_16,p:{y:-167.95,text:"0"}},{t:this.text_15,p:{y:-167.95,text:"1"}},{t:this.text_14,p:{text:"3",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"0"}},{t:this.text_11,p:{y:-167.95,text:"0"}},{t:this.text_10,p:{y:-167.95,text:"0"}},{t:this.text_9,p:{x:-319.35,y:-167.95,text:"1"}},{t:this.text_8,p:{x:-281.8,y:-167.95,text:"3"}},{t:this.text_7,p:{y:-13.9,text:"0,0"}},{t:this.text_6,p:{text:"0,9",y:-13.9}},{t:this.text_5,p:{y:-13.9,text:"0,0"}},{t:this.text_4,p:{y:-13.9,text:"0,0"}},{t:this.text_3,p:{x:-300.6,y:-13.9,text:"0,1"}}]},2).to({state:[{t:this.instance_10},{t:this.text_17,p:{y:-167.95,lineHeight:59.45}},{t:this.text_16,p:{y:-167.95,text:"1"}},{t:this.text_15,p:{y:-167.95,text:"1"}},{t:this.text_14,p:{text:"3",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"0"}},{t:this.text_11,p:{y:-167.95,text:"0"}},{t:this.text_10,p:{y:-167.95,text:"0"}},{t:this.text_9,p:{x:-318.85,y:-167.95,text:"1"}},{t:this.text_8,p:{x:-281.3,y:-167.95,text:"3"}},{t:this.text_7,p:{y:-14.55,text:"0,0"}},{t:this.text_6,p:{text:"0,9",y:-14.55}},{t:this.text_5,p:{y:-14.55,text:"0,0"}},{t:this.text_4,p:{y:-14.55,text:"0,0"}},{t:this.text_3,p:{x:-300.1,y:-14.55,text:"0,1"}}]},51).to({state:[{t:this.instance_11},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"1"}},{t:this.text_14,p:{text:"3",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"0"}},{t:this.text_11,p:{y:-167.95,text:"0"}},{t:this.text_10,p:{y:-167.95,text:"0"}},{t:this.text_9,p:{x:-319.35,y:-167.95,text:"1"}},{t:this.text_8,p:{x:-281.8,y:-167.95,text:"5"}},{t:this.text_7,p:{y:-14.55,text:"1,0"}},{t:this.text_6,p:{text:"0,9",y:-14.55}},{t:this.text_5,p:{y:-14.55,text:"0,0"}},{t:this.text_4,p:{y:-14.55,text:"0,0"}},{t:this.text_3,p:{x:-300.6,y:-14.55,text:"0,1"}}]},4).to({state:[{t:this.instance_12},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"1"}},{t:this.text_14,p:{text:"3",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"0"}},{t:this.text_11,p:{y:-167.95,text:"0"}},{t:this.text_10,p:{y:-167.95,text:"9"}},{t:this.text_9,p:{x:-318.85,y:-167.95,text:"2"}},{t:this.text_8,p:{x:-281.3,y:-167.95,text:"4"}},{t:this.text_7,p:{y:-14.55,text:"1,0"}},{t:this.text_6,p:{text:"0,9",y:-14.55}},{t:this.text_5,p:{y:-14.55,text:"0,0"}},{t:this.text_4,p:{y:-14.55,text:"5,9"}},{t:this.text_3,p:{x:-300.1,y:-14.55,text:"5,1"}}]},32).to({state:[{t:this.instance_13},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"1"}},{t:this.text_14,p:{text:"3",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"0"}},{t:this.text_11,p:{y:-167.95,text:"0"}},{t:this.text_10,p:{y:-167.95,text:"9"}},{t:this.text_9,p:{x:-319.35,y:-167.95,text:"2"}},{t:this.text_8,p:{x:-281.8,y:-167.95,text:"4"}},{t:this.text_7,p:{y:-14.55,text:"1,0"}},{t:this.text_6,p:{text:"0,9",y:-14.55}},{t:this.text_5,p:{y:-14.55,text:"0,0"}},{t:this.text_4,p:{y:-14.55,text:"5,9"}},{t:this.text_3,p:{x:-300.6,y:-14.55,text:"5,1"}}]},1).to({state:[{t:this.instance_14},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"1"}},{t:this.text_14,p:{text:"3",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"0"}},{t:this.text_11,p:{y:-167.95,text:"1"}},{t:this.text_10,p:{y:-167.95,text:"8"}},{t:this.text_9,p:{x:-319.35,y:-167.95,text:"3"}},{t:this.text_8,p:{x:-281.8,y:-167.95,text:"3"}},{t:this.text_7,p:{y:-14.55,text:"1,0"}},{t:this.text_6,p:{text:"0,9",y:-14.55}},{t:this.text_5,p:{y:-14.55,text:"0,0"}},{t:this.text_4,p:{y:-14.55,text:"5,9"}},{t:this.text_3,p:{x:-300.6,y:-14.55,text:"13,5"}}]},2).to({state:[{t:this.instance_15},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"1"}},{t:this.text_14,p:{text:"3",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"0"}},{t:this.text_11,p:{y:-167.95,text:"2"}},{t:this.text_10,p:{y:-167.95,text:"5"}},{t:this.text_9,p:{x:-318.85,y:-167.95,text:"4"}},{t:this.text_8,p:{x:-281.3,y:-167.95,text:"0"}},{t:this.text_7,p:{y:-14.55,text:"1,0"}},{t:this.text_6,p:{text:"0,9",y:-14.55}},{t:this.text_5,p:{y:-14.55,text:"0,0"}},{t:this.text_4,p:{y:-14.55,text:"22,5"}},{t:this.text_3,p:{x:-300.1,y:-14.55,text:"15,5"}}]},2).to({state:[{t:this.instance_16},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"1"}},{t:this.text_14,p:{text:"3",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"0"}},{t:this.text_11,p:{y:-167.95,text:"2"}},{t:this.text_10,p:{y:-167.95,text:"9"}},{t:this.text_9,p:{x:-319.35,y:-167.95,text:"4"}},{t:this.text_8,p:{x:-281.8,y:-167.95,text:"4"}},{t:this.text_7,p:{y:-14.55,text:"1,0"}},{t:this.text_6,p:{text:"0,9",y:-14.55}},{t:this.text_5,p:{y:-14.55,text:"0,0"}},{t:this.text_4,p:{y:-14.55,text:"24,2"}},{t:this.text_3,p:{x:-300.6,y:-14.55,text:"19,2"}}]},2).to({state:[{t:this.instance_17},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"1"}},{t:this.text_14,p:{text:"3",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"0"}},{t:this.text_11,p:{y:-167.95,text:"2"}},{t:this.text_10,p:{y:-167.95,text:"9"}},{t:this.text_9,p:{x:-318.85,y:-167.95,text:"4"}},{t:this.text_8,p:{x:-281.3,y:-167.95,text:"4"}},{t:this.text_7,p:{y:-14.65,text:"1,0"}},{t:this.text_6,p:{text:"0,9",y:-14.65}},{t:this.text_5,p:{y:-14.65,text:"0,0"}},{t:this.text_4,p:{y:-14.65,text:"24,2"}},{t:this.text_3,p:{x:-300.1,y:-14.65,text:"19,2"}}]},106).to({state:[{t:this.instance_18},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"1"}},{t:this.text_14,p:{text:"8",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"0"}},{t:this.text_11,p:{y:-167.95,text:"2"}},{t:this.text_10,p:{y:-167.95,text:"9"}},{t:this.text_9,p:{x:-318.85,y:-167.95,text:"4"}},{t:this.text_8,p:{x:-281.3,y:-167.95,text:"9"}},{t:this.text_7,p:{y:-14.55,text:"1,0"}},{t:this.text_6,p:{text:"5,8",y:-14.55}},{t:this.text_5,p:{y:-14.55,text:"0,0"}},{t:this.text_4,p:{y:-14.55,text:"24,2"}},{t:this.text_3,p:{x:-300.1,y:-14.55,text:"19,2"}}]},24).to({state:[{t:this.instance_19},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"1"}},{t:this.text_14,p:{text:"8",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"0"}},{t:this.text_11,p:{y:-167.95,text:"2"}},{t:this.text_10,p:{y:-167.95,text:"9"}},{t:this.text_9,p:{x:-319.35,y:-167.95,text:"4"}},{t:this.text_8,p:{x:-281.8,y:-167.95,text:"9"}},{t:this.text_7,p:{y:-14.55,text:"1,0"}},{t:this.text_6,p:{text:"10,1",y:-14.55}},{t:this.text_5,p:{y:-14.55,text:"0,0"}},{t:this.text_4,p:{y:-14.55,text:"24,2"}},{t:this.text_3,p:{x:-300.6,y:-14.55,text:"19,2"}}]},4).to({state:[{t:this.instance_20},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"2"}},{t:this.text_14,p:{text:"0",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"0"}},{t:this.text_11,p:{y:-167.95,text:"2"}},{t:this.text_10,p:{y:-167.95,text:"9"}},{t:this.text_9,p:{x:-318.85,y:-167.95,text:"5"}},{t:this.text_8,p:{x:-281.3,y:-167.95,text:"1"}},{t:this.text_7,p:{y:-14.55,text:"1,0"}},{t:this.text_6,p:{text:"23,4",y:-14.55}},{t:this.text_5,p:{y:-14.55,text:"0,0"}},{t:this.text_4,p:{y:-14.55,text:"24,2"}},{t:this.text_3,p:{x:-300.1,y:-14.55,text:"19,2"}}]},2).to({state:[{t:this.instance_21},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"2"}},{t:this.text_14,p:{text:"0",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"0"}},{t:this.text_11,p:{y:-167.95,text:"2"}},{t:this.text_10,p:{y:-167.95,text:"9"}},{t:this.text_9,p:{x:-319.35,y:-167.95,text:"5"}},{t:this.text_8,p:{x:-281.8,y:-167.95,text:"1"}},{t:this.text_7,p:{y:-14.55,text:"1,0"}},{t:this.text_6,p:{text:"23,4",y:-14.55}},{t:this.text_5,p:{y:-14.55,text:"0,0"}},{t:this.text_4,p:{y:-14.55,text:"24,2"}},{t:this.text_3,p:{x:-300.6,y:-14.55,text:"19,2"}}]},1).to({state:[{t:this.instance_22},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"2"}},{t:this.text_14,p:{text:"0",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"0"}},{t:this.text_11,p:{y:-167.95,text:"3"}},{t:this.text_10,p:{y:-167.95,text:"9"}},{t:this.text_9,p:{x:-319.35,y:-167.95,text:"5"}},{t:this.text_8,p:{x:-281.8,y:-167.95,text:"6"}},{t:this.text_7,p:{y:-15.2,text:"1,0"}},{t:this.text_6,p:{text:"23,4",y:-15.2}},{t:this.text_5,p:{y:-15.2,text:"0,0"}},{t:this.text_4,p:{y:-15.2,text:"26,2"}},{t:this.text_3,p:{x:-300.6,y:-15.2,text:"21,3"}}]},2).to({state:[{t:this.instance_23},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"2"}},{t:this.text_14,p:{text:"0",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"0"}},{t:this.text_11,p:{y:-167.95,text:"3"}},{t:this.text_10,p:{y:-167.95,text:"6"}},{t:this.text_9,p:{x:-319.35,y:-167.95,text:"5"}},{t:this.text_8,p:{x:-281.8,y:-167.95,text:"6"}},{t:this.text_7,p:{y:-15.2,text:"1,0"}},{t:this.text_6,p:{text:"23,4",y:-15.2}},{t:this.text_5,p:{y:-15.2,text:"0,0"}},{t:this.text_4,p:{y:-15.2,text:"26,2"}},{t:this.text_3,p:{x:-300.6,y:-15.2,text:"21,3"}}]},3).to({state:[{t:this.instance_24},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"2"}},{t:this.text_14,p:{text:"0",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"0"}},{t:this.text_11,p:{y:-167.95,text:"4"}},{t:this.text_10,p:{y:-167.95,text:"9"}},{t:this.text_9,p:{x:-319.35,y:-167.95,text:"5"}},{t:this.text_8,p:{x:-281.8,y:-167.95,text:"9"}},{t:this.text_7,p:{y:-15.2,text:"1,0"}},{t:this.text_6,p:{text:"23,4",y:-15.2}},{t:this.text_5,p:{y:-15.2,text:"0,0"}},{t:this.text_4,p:{y:-15.2,text:"28,3"}},{t:this.text_3,p:{x:-300.6,y:-15.2,text:"21,8"}}]},4).to({state:[{t:this.instance_25},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"2"}},{t:this.text_14,p:{text:"0",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"0"}},{t:this.text_11,p:{y:-167.95,text:"4"}},{t:this.text_10,p:{y:-167.95,text:"3"}},{t:this.text_9,p:{x:-319.35,y:-167.95,text:"6"}},{t:this.text_8,p:{x:-281.8,y:-167.95,text:"5"}},{t:this.text_7,p:{y:-15.2,text:"1,0"}},{t:this.text_6,p:{text:"23,4",y:-15.2}},{t:this.text_5,p:{y:-15.2,text:"0,0"}},{t:this.text_4,p:{y:-15.2,text:"32,1"}},{t:this.text_3,p:{x:-300.6,y:-15.2,text:"21,8"}}]},7).to({state:[{t:this.instance_26},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"2"}},{t:this.text_14,p:{text:"0",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"1"}},{t:this.text_11,p:{y:-167.95,text:"4"}},{t:this.text_10,p:{y:-167.95,text:"3"}},{t:this.text_9,p:{x:-318.85,y:-167.95,text:"6"}},{t:this.text_8,p:{x:-281.3,y:-167.95,text:"6"}},{t:this.text_7,p:{y:-15.2,text:"1,0"}},{t:this.text_6,p:{text:"23,4",y:-15.2}},{t:this.text_5,p:{y:-15.2,text:"3,2"}},{t:this.text_4,p:{y:-15.2,text:"32,1"}},{t:this.text_3,p:{x:-300.1,y:-15.2,text:"21,8"}}]},8).to({state:[{t:this.instance_27},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"2"}},{t:this.text_14,p:{text:"0",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"1"}},{t:this.text_11,p:{y:-167.95,text:"4"}},{t:this.text_10,p:{y:-167.95,text:"3"}},{t:this.text_9,p:{x:-319.35,y:-167.95,text:"6"}},{t:this.text_8,p:{x:-281.8,y:-167.95,text:"6"}},{t:this.text_7,p:{y:-15.2,text:"1,0"}},{t:this.text_6,p:{text:"23,4",y:-15.2}},{t:this.text_5,p:{y:-15.2,text:"6,7"}},{t:this.text_4,p:{y:-15.2,text:"32,1"}},{t:this.text_3,p:{x:-300.6,y:-15.2,text:"21,8"}}]},4).to({state:[{t:this.instance_28},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"2"}},{t:this.text_14,p:{text:"0",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"1"}},{t:this.text_11,p:{y:-167.95,text:"4"}},{t:this.text_10,p:{y:-167.95,text:"3"}},{t:this.text_9,p:{x:-319.35,y:-167.95,text:"6"}},{t:this.text_8,p:{x:-281.8,y:-167.95,text:"6"}},{t:this.text_7,p:{y:-15.2,text:"1,0"}},{t:this.text_6,p:{text:"23,4",y:-15.2}},{t:this.text_5,p:{y:-15.2,text:"6,7"}},{t:this.text_4,p:{y:-15.2,text:"32,1"}},{t:this.text_3,p:{x:-300.6,y:-15.2,text:"21,8"}}]},1).to({state:[{t:this.instance_29},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"2"}},{t:this.text_14,p:{text:"0",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"1"}},{t:this.text_11,p:{y:-167.95,text:"4"}},{t:this.text_10,p:{y:-167.95,text:"3"}},{t:this.text_9,p:{x:-318.85,y:-167.95,text:"6"}},{t:this.text_8,p:{x:-281.3,y:-167.95,text:"6"}},{t:this.text_7,p:{y:-15.2,text:"1,0"}},{t:this.text_6,p:{text:"23,4",y:-15.2}},{t:this.text_5,p:{y:-15.2,text:"6,7"}},{t:this.text_4,p:{y:-15.2,text:"32,1"}},{t:this.text_3,p:{x:-300.1,y:-15.2,text:"21,8"}}]},1).to({state:[{t:this.instance_30},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"2"}},{t:this.text_14,p:{text:"0",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"1"}},{t:this.text_11,p:{y:-167.95,text:"4"}},{t:this.text_10,p:{y:-167.95,text:"3"}},{t:this.text_9,p:{x:-319.35,y:-167.95,text:"6"}},{t:this.text_8,p:{x:-281.8,y:-167.95,text:"6"}},{t:this.text_7,p:{y:-15.2,text:"10,5"}},{t:this.text_6,p:{text:"23,4",y:-15.2}},{t:this.text_5,p:{y:-15.2,text:"6,7"}},{t:this.text_4,p:{y:-15.2,text:"32,1"}},{t:this.text_3,p:{x:-300.6,y:-15.2,text:"21,8"}}]},2).to({state:[{t:this.instance_31},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"2"}},{t:this.text_14,p:{text:"0",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"1"}},{t:this.text_11,p:{y:-167.95,text:"4"}},{t:this.text_10,p:{y:-167.95,text:"3"}},{t:this.text_9,p:{x:-319.35,y:-167.95,text:"6"}},{t:this.text_8,p:{x:-281.8,y:-167.95,text:"6"}},{t:this.text_7,p:{y:-15.2,text:"22,8"}},{t:this.text_6,p:{text:"23,4",y:-15.2}},{t:this.text_5,p:{y:-15.2,text:"6,7"}},{t:this.text_4,p:{y:-15.2,text:"32,1"}},{t:this.text_3,p:{x:-300.6,y:-15.2,text:"21,8"}}]},3).to({state:[{t:this.instance_32},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"2"}},{t:this.text_14,p:{text:"0",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"1"}},{t:this.text_11,p:{y:-167.95,text:"4"}},{t:this.text_10,p:{y:-167.95,text:"3"}},{t:this.text_9,p:{x:-319.35,y:-167.95,text:"6"}},{t:this.text_8,p:{x:-281.8,y:-167.95,text:"6"}},{t:this.text_7,p:{y:-15.2,text:"4,1"}},{t:this.text_6,p:{text:"23,4",y:-15.2}},{t:this.text_5,p:{y:-15.2,text:"6,7"}},{t:this.text_4,p:{y:-15.2,text:"32,1"}},{t:this.text_3,p:{x:-300.6,y:-15.2,text:"21,8"}}]},4).to({state:[{t:this.instance_33},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"2"}},{t:this.text_14,p:{text:"0",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"1"}},{t:this.text_11,p:{y:-167.95,text:"4"}},{t:this.text_10,p:{y:-167.95,text:"3"}},{t:this.text_9,p:{x:-319.35,y:-167.95,text:"6"}},{t:this.text_8,p:{x:-281.8,y:-167.95,text:"6"}},{t:this.text_7,p:{y:-15.2,text:"40,8"}},{t:this.text_6,p:{text:"23,4",y:-15.2}},{t:this.text_5,p:{y:-15.2,text:"6,7"}},{t:this.text_4,p:{y:-15.2,text:"32,1"}},{t:this.text_3,p:{x:-300.6,y:-15.2,text:"21,8"}}]},3).to({state:[{t:this.instance_34},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"2"}},{t:this.text_14,p:{text:"0",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"1"}},{t:this.text_11,p:{y:-167.95,text:"4"}},{t:this.text_10,p:{y:-167.95,text:"3"}},{t:this.text_9,p:{x:-319.35,y:-167.95,text:"6"}},{t:this.text_8,p:{x:-281.8,y:-167.95,text:"6"}},{t:this.text_7,p:{y:-15.2,text:"40,8"}},{t:this.text_6,p:{text:"23,4",y:-15.2}},{t:this.text_5,p:{y:-15.2,text:"6,7"}},{t:this.text_4,p:{y:-15.2,text:"32,1"}},{t:this.text_3,p:{x:-300.6,y:-15.2,text:"28,7"}}]},2).to({state:[{t:this.instance_35},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"2"}},{t:this.text_14,p:{text:"0",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"1"}},{t:this.text_11,p:{y:-167.95,text:"4"}},{t:this.text_10,p:{y:-167.95,text:"3"}},{t:this.text_9,p:{x:-319.35,y:-167.95,text:"6"}},{t:this.text_8,p:{x:-281.8,y:-167.95,text:"6"}},{t:this.text_7,p:{y:-15.2,text:"47,8"}},{t:this.text_6,p:{text:"30,5",y:-15.2}},{t:this.text_5,p:{y:-15.2,text:"8,1"}},{t:this.text_4,p:{y:-15.2,text:"38,2"}},{t:this.text_3,p:{x:-300.6,y:-15.2,text:"31,1"}}]},82).to({state:[{t:this.instance_36},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"2"}},{t:this.text_14,p:{text:"0",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"1"}},{t:this.text_11,p:{y:-167.95,text:"4"}},{t:this.text_10,p:{y:-167.95,text:"4"}},{t:this.text_9,p:{x:-318.85,y:-167.95,text:"6"}},{t:this.text_8,p:{x:-281.3,y:-167.95,text:"6"}},{t:this.text_7,p:{y:-15.85,text:"51,6"}},{t:this.text_6,p:{text:"35,9",y:-15.85}},{t:this.text_5,p:{y:-15.85,text:"8,7"}},{t:this.text_4,p:{y:-15.85,text:"42,8"}},{t:this.text_3,p:{x:-300.1,y:-15.85,text:"32,2"}}]},11).to({state:[{t:this.instance_37},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"2"}},{t:this.text_14,p:{text:"0",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"1"}},{t:this.text_11,p:{y:-167.95,text:"4"}},{t:this.text_10,p:{y:-167.95,text:"5"}},{t:this.text_9,p:{x:-319.35,y:-167.95,text:"6"}},{t:this.text_8,p:{x:-281.8,y:-167.95,text:"8"}},{t:this.text_7,p:{y:-15.85,text:"55,1"}},{t:this.text_6,p:{text:"39,7",y:-15.85}},{t:this.text_5,p:{y:-15.85,text:"10,7"}},{t:this.text_4,p:{y:-15.85,text:"48,1"}},{t:this.text_3,p:{x:-300.6,y:-15.85,text:"48,1"}}]},8).to({state:[{t:this.instance_38},{t:this.text_17,p:{y:-167.95,lineHeight:49.25}},{t:this.text_16,p:{y:-167.95,text:"2"}},{t:this.text_15,p:{y:-167.95,text:"2"}},{t:this.text_14,p:{text:"0",y:-167.95}},{t:this.text_13,p:{y:-168.55}},{t:this.text_12,p:{y:-167.95,text:"1"}},{t:this.text_11,p:{y:-167.95,text:"4"}},{t:this.text_10,p:{y:-167.95,text:"5"}},{t:this.text_9,p:{x:-319.35,y:-167.95,text:"6"}},{t:this.text_8,p:{x:-281.8,y:-167.95,text:"8"}},{t:this.text_7,p:{y:-15.85,text:"55,1"}},{t:this.text_6,p:{text:"39,7",y:-15.85}},{t:this.text_5,p:{y:-15.85,text:"10,7"}},{t:this.text_4,p:{y:-15.85,text:"48,1"}},{t:this.text_3,p:{x:-300.6,y:-15.85,text:"43,6"}}]},1).wait(233));

	// bolla_1_1
	this.instance_39 = new lib.Tween5("synched",0);
	this.instance_39.setTransform(101.05,7.6);
	this.instance_39._off = true;

	this.instance_40 = new lib.Tween6("synched",0);
	this.instance_40.setTransform(-43.75,47.9);
	this.instance_40._off = true;

	this.timeline.addTween(cjs.Tween.get(this.instance_39).wait(42).to({_off:false},0).to({y:32.65},4).to({y:7.6},7).wait(1).to({x:101.25,y:-22.5},0).wait(1).to({x:101.45,y:-52.6},0).wait(1).to({x:101.65,y:-82.7},0).wait(1).to({x:101.8,y:-112.8},0).wait(1).to({x:102,y:-142.9},0).wait(1).to({x:102.2,y:-173},0).wait(1).to({x:96.5,y:-202.15},0).wait(1).to({x:85.1,y:-229.8},0).wait(1).to({x:70.25,y:-255},0).wait(1).to({x:47.2,y:-272.3},0).wait(1).to({x:17.1,y:-276.5},0).wait(1).to({x:-13,y:-276.55},0).wait(1).to({x:-35.45,y:-260.65},0).wait(1).to({x:-49.15,y:-234.15},0).wait(1).to({x:-56.3,y:-205.2},0).wait(1).to({x:-68,y:-177.7},0).wait(1).to({x:-81.2,y:-151.55},0).wait(1).to({x:-88.45,y:-122.35},0).wait(1).to({x:-95.7,y:-93.15},0).wait(1).to({x:-102.95,y:-63.9},0).wait(1).to({x:-110.2,y:-34.7},0).wait(1).to({x:-112,y:-6.55},0).wait(1).to({x:-92.2,y:16},0).wait(1).to({x:-68.45,y:32.85},0).to({_off:true},1).wait(596));
	this.timeline.addTween(cjs.Tween.get(this.instance_40).wait(78).to({_off:false},0).to({guide:{path:[-43.7,47.9,26.3,-35.5,96.2,-118.8]}},10).wait(1).to({x:93.85,y:-112.45},0).to({guide:{path:[93.8,-112.4,81.8,-68.1,69.8,-23.8,66.9,-17.3,63.9,-10.8,57,-1.3,50,8.2,46.9,13.7,43.8,19.1,37.7,24.8,31.5,30.4,22.8,33.5,14,36.6,2.7,38.4,-8.7,40.2,-9.2,45.3,-9.7,50.4]}},24).wait(1).to({x:-28.85,y:32.6},0).to({x:57.1,y:-152.4},10).wait(1).to({x:57.35,y:-150.7},0).to({guide:{path:[57.3,-150.6,61.9,-116.2,66.6,-81.8,70.4,-53.2,74.3,-24.7,72.7,-22.5,71.1,-20.4]}},8).to({guide:{path:[71,-20.3,58.9,-4,46.7,12.3,45.9,16,45.1,19.7,43.5,23.6,41.8,27.5,24.1,35.6,6.3,43.8]}},10).wait(3).to({x:6.25,y:43.8},0).to({guide:{path:[6.2,43.8,6.2,43.8,6.2,43.8,0.5,24,-5.2,4.2,-12.3,-20.9,-19.5,-46.1]}},12).to({guide:{path:[-19.6,-46.1,-20.2,-48.4,-20.9,-50.6,-60.2,-21.5,-99.6,7.6]}},9).to({x:-43.65,y:44},10).wait(16).to({startPosition:0},0).wait(25).to({x:-40.75,y:44.5},0).to({guide:{path:[-41.6,44.5,-43.9,50.8,-46.3,57.1,28.6,-12.9,103.5,-82.9]}},12).to({guide:{path:[102.8,-83.6,102.3,-83.5,101.7,-83.5,74.4,-92.2,41.2,-97,-25.3,-106.6,-55.2,-87,-85,-67.4,-108.2,-44.5,-119.5,-33.3,-125.1,-25.8]}},13).to({guide:{path:[-124.5,-25.3,-108,-1.8,-91.4,21.7,-80.2,27.9,-69,34]}},8).to({guide:{path:[-69,34.1,-69,34.1,-68.9,34.2,-71.2,33.4,-73.4,32.7,-74.9,32.4,-73.8,33.4,-72.7,34.4,-68.9,36.8,-57,44.2,-49.9,49.8]}},4).to({guide:{path:[-49.9,49.8,-49.9,49.9,-49.8,49.9,25.8,-60.4,101.4,-170.7]}},13).to({guide:{path:[101.5,-170.7,101.6,-170.9,101.7,-171.2,100.9,-173,100.2,-174.8,98.1,-179.3,95.1,-184.2,85.4,-199.9,70.7,-213.2,23.8,-255.4,-56.2,-257.2]}},12).wait(1).to({x:-56.75,y:-257.3},0).to({startPosition:0},1,cjs.Ease.none).to({startPosition:0},1,cjs.Ease.none).to({guide:{path:[-56.7,-256.4,-62.5,-256.5,-68.4,-256.6,-68.4,-230,-68.4,-203.4], orient:'fixed'}},4,cjs.Ease.none).to({guide:{path:[-68.4,-203.5,-68.4,-202.7,-68.4,-202,-73.2,-202,-78,-202,-78,-202.7,-78,-203.5], orient:'fixed'}},3,cjs.Ease.none).to({guide:{path:[-78,-203.5,-78,-221.6,-78,-239.7], orient:'fixed'}},5,cjs.Ease.none).to({guide:{path:[-78.1,-239.6,-78.1,-239.6,-78.1,-239.6,-83.9,-239.6,-89.9,-239.6], orient:'fixed'}},3,cjs.Ease.none).to({startPosition:0},2,cjs.Ease.none).to({guide:{path:[-89.8,-239.6,-90.1,-239.6,-90.5,-239.6,-91,-239.6,-91,-196.3,-91,-153,-90.5,-66.4], orient:'fixed'}},4,cjs.Ease.none).to({startPosition:0},1,cjs.Ease.none).to({guide:{path:[-90.4,-66.4,-90.4,-65.7,-90.4,-65.1,-90.4,-64.8,-74.5,-64.8,-58.6,-64.8,-26.8,-65.1], orient:'fixed'}},3,cjs.Ease.none).to({startPosition:0},1,cjs.Ease.none).to({guide:{path:[-26.6,-65,-26,-65,-25.3,-65,-25.3,-36,-25.3,-7,-25.3,-7,-25.3,-7], orient:'fixed'}},3,cjs.Ease.none).to({startPosition:0},1,cjs.Ease.none).to({guide:{path:[-25.3,-7,-25.3,-7.4,-20.9,-7.5,-16.6,-7.6,-7.9,-7.5,0.9,-7.3,9.7,-7,9.7,-7,9.7,-7], orient:'fixed'}},3,cjs.Ease.none).to({startPosition:0},2,cjs.Ease.none).to({startPosition:0},2,cjs.Ease.none).to({guide:{path:[9.7,-7,9.7,-73.6,9.7,-140.3,9.7,-140.3,9.7,-140.3], orient:'fixed'}},3,cjs.Ease.none).to({guide:{path:[9.7,-140.4,-7.8,-140.4,-25.3,-140.4,-25.3,-140.4,-25.3,-140.4], orient:'fixed'}},3,cjs.Ease.none).to({startPosition:0},1,cjs.Ease.none).to({guide:{path:[-25.3,-140.3,-25.3,-182.6,-25.3,-224.9], orient:'fixed'}},3,cjs.Ease.none).to({guide:{path:[-25.3,-224.9,-25.3,-225.2,-25.3,-225.5,-5.7,-225.5,13.8,-225.5,13.8,-225.2,13.8,-224.9], orient:'fixed'}},3,cjs.Ease.none).to({startPosition:0},1,cjs.Ease.none).to({guide:{path:[13.9,-224.9,13.9,-196.7,13.9,-168.5], orient:'fixed'}},3,cjs.Ease.none).to({guide:{path:[13.9,-168.5,13.9,-168.5,13.9,-168.5,13.9,-168.7,20.5,-168.8,27.2,-168.9,40.4,-168.8,53.7,-168.7,67,-168.5,67,-168.5,67,-168.5], orient:'fixed'}},3,cjs.Ease.none).to({startPosition:0},2,cjs.Ease.none).to({startPosition:0},2,cjs.Ease.none).to({guide:{path:[67.1,-168.5,67.1,-123.9,67.1,-79.4], orient:'fixed'}},3,cjs.Ease.none).to({startPosition:0},1,cjs.Ease.none).to({guide:{path:[67.1,-79.3,67.1,-79.3,67.1,-79.3,67.1,-79.4,54.8,-79.4,42.4,-79.4,17.8,-79.3,17.8,-79.3,17.8,-78.7], orient:'fixed'}},3,cjs.Ease.none).to({startPosition:0},2,cjs.Ease.none).to({guide:{path:[17.7,-78.7,17.7,-73.1,17.7,-8.8,17.8,-8.8,17.9,-8.8], orient:'fixed'}},3,cjs.Ease.none).to({x:58.7,y:-7.25},3,cjs.Ease.none).to({guide:{path:[58.7,-7.1,48.6,8.9,38.5,25,17.1,33.7,-4.3,42.4], orient:'fixed'}},7,cjs.Ease.none).wait(39).to({startPosition:0},0).to({guide:{path:[-4.3,42.3,-4.3,45.9,-4.4,49.4]}},3).to({guide:{path:[-4.4,49.5,-4.4,52.6,-4.4,55.8,-82.6,-11.5,-160.7,-78.7,-160.7,-78.7,-160.6,-78.7]}},12).to({guide:{path:[-160.6,-78.8,-139.6,-94.9,-113.3,-109.5,-60.6,-138.8,-33.9,-131.2,-30.2,-130.2,-26.2,-128.3]}},10).to({guide:{path:[-26.1,-128.4,-1.1,-117,36.2,-75.8,58,-51.9,74.4,-29.5,74.2,-29.2,74.1,-29]}},9).to({guide:{path:[74,-28.8,56.6,-1.6,39.2,25.7,39.2,25.7,39.2,25.7]}},11).to({guide:{path:[39.2,25.8,10.8,35.2,-17.6,44.6,-19.3,45.1,-21.1,45.7,-23,103.4,-24.9,161.2]}},18).to({_off:true},205).wait(1));

	// bolla
	this.instance_41 = new lib.bolla();
	this.instance_41.setTransform(-26.35,159.8);

	this.instance_42 = new lib.bolla2();
	this.instance_42.setTransform(99.2,81.95);
	this.instance_42._off = true;

	this.timeline.addTween(cjs.Tween.get(this.instance_41).wait(20).to({_off:true,guide:{path:[-26.2,159.8,-5.6,160,7.2,160.7,27.3,158.4,47.4,156.2,54.1,154.3,60.8,152.4,70.7,145.6,80.7,138.9,84.5,134.1,88.4,129.3,91.6,124.2,94.8,119.1,96.4,113.6,98,108.2,98.6,95.1,99.2,82]}},19).wait(635));
	this.timeline.addTween(cjs.Tween.get(this.instance_42).wait(20).to({_off:false},19).wait(1).to({visible:false},0).to({y:7.6},2).to({_off:true},1).wait(631));

	// molla
	this.instance_43 = new lib.molla();
	this.instance_43.setTransform(100.65,32.2);

	this.timeline.addTween(cjs.Tween.get(this.instance_43).wait(44).to({scaleY:0.5973,y:38.7},0).wait(1).to({scaleY:0.4516,y:41.3},0).wait(1).to({scaleY:0.36,y:42.6},0).wait(1).to({scaleY:0.2685,y:43.9},0).wait(1).to({regX:0.1,scaleY:0.3041,x:100.7,y:42.6},0).wait(1).to({regX:0,scaleY:0.4491,x:100.6,y:40.2167},0).wait(1).to({scaleY:0.5585,y:37.8333},0).wait(1).to({scaleY:0.668,y:35.45},0).wait(1).to({scaleY:0.85,y:33.5},0).wait(1).to({scaleY:1,x:100.65,y:32.2},0).wait(621));

	// roda_central
	this.instance_44 = new lib.CachedBmp_366();
	this.instance_44.setTransform(-52.25,-169.6,0.5,0.5);

	this.instance_45 = new lib.CachedBmp_367();
	this.instance_45.setTransform(-52.25,-169.6,0.5,0.5);

	this.instance_46 = new lib.CachedBmp_368();
	this.instance_46.setTransform(-52.25,-169.6,0.5,0.5);

	this.instance_47 = new lib.Tween18("synched",0);
	this.instance_47.setTransform(-26.35,-144.95);
	this.instance_47._off = true;

	this.instance_48 = new lib.Tween19("synched",0);
	this.instance_48.setTransform(-26.35,-144.95);

	this.timeline.addTween(cjs.Tween.get({}).to({state:[{t:this.instance_44}]}).to({state:[{t:this.instance_45}]},20).to({state:[{t:this.instance_46}]},95).to({state:[{t:this.instance_47}]},315).to({state:[{t:this.instance_47}]},6).to({state:[{t:this.instance_48}]},11).wait(227));
	this.timeline.addTween(cjs.Tween.get(this.instance_47).wait(430).to({_off:false},0).to({scaleX:1.4265,scaleY:1.4265,rotation:180},6).to({_off:true,scaleX:1,scaleY:1,rotation:360},11).wait(227));

	// embut
	this.instance_49 = new lib.CachedBmp_369();
	this.instance_49.setTransform(-84.05,-265.65,0.5,0.5);
	this.instance_49._off = true;

	this.timeline.addTween(cjs.Tween.get(this.instance_49).wait(289).to({_off:false},0).wait(385));

	// sectors
	this.instance_50 = new lib.CachedBmp_378();
	this.instance_50.setTransform(-96.85,-178.55,0.5,0.5);

	this.instance_51 = new lib.CachedBmp_866();
	this.instance_51.setTransform(-106.05,-184.65,0.5,0.5);

	this.instance_52 = new lib.CachedBmp_865();
	this.instance_52.setTransform(-84.05,-265.65,0.5,0.5);

	this.instance_53 = new lib.CachedBmp_375();
	this.instance_53.setTransform(8.1,-232.55,0.5,0.5);

	this.instance_54 = new lib.CachedBmp_864();
	this.instance_54.setTransform(-0.95,-238.65,0.5,0.5);

	this.instance_55 = new lib.CachedBmp_373();
	this.instance_55.setTransform(61,-177.8,0.5,0.5);

	this.instance_56 = new lib.CachedBmp_863();
	this.instance_56.setTransform(51.75,-183.9,0.5,0.5);

	this.instance_57 = new lib.CachedBmp_371();
	this.instance_57.setTransform(-31.5,-75.05,0.5,0.5);

	this.instance_58 = new lib.CachedBmp_862();
	this.instance_58.setTransform(-41,-81.15,0.5,0.5);

	this.instance_59 = new lib.CachedBmp_387();
	this.instance_59.setTransform(-96.85,-178.55,0.5,0.5);

	this.instance_60 = new lib.CachedBmp_871();
	this.instance_60.setTransform(-106.05,-184.65,0.5,0.5);

	this.instance_61 = new lib.CachedBmp_870();
	this.instance_61.setTransform(-84.05,-265.65,0.5,0.5);

	this.instance_62 = new lib.CachedBmp_384();
	this.instance_62.setTransform(8.1,-232.55,0.5,0.5);

	this.instance_63 = new lib.CachedBmp_869();
	this.instance_63.setTransform(-0.95,-238.65,0.5,0.5);

	this.instance_64 = new lib.CachedBmp_382();
	this.instance_64.setTransform(61,-177.8,0.5,0.5);

	this.instance_65 = new lib.CachedBmp_868();
	this.instance_65.setTransform(51.75,-183.9,0.5,0.5);

	this.instance_66 = new lib.CachedBmp_380();
	this.instance_66.setTransform(-31.5,-75.05,0.5,0.5);

	this.instance_67 = new lib.CachedBmp_867();
	this.instance_67.setTransform(-41,-81.15,0.5,0.5);

	this.instance_68 = new lib.CachedBmp_396();
	this.instance_68.setTransform(-96.85,-178.55,0.5,0.5);

	this.instance_69 = new lib.CachedBmp_876();
	this.instance_69.setTransform(-106.05,-184.65,0.5,0.5);

	this.instance_70 = new lib.CachedBmp_875();
	this.instance_70.setTransform(-84.05,-265.65,0.5,0.5);

	this.instance_71 = new lib.CachedBmp_393();
	this.instance_71.setTransform(8.1,-232.55,0.5,0.5);

	this.instance_72 = new lib.CachedBmp_874();
	this.instance_72.setTransform(-0.95,-238.65,0.5,0.5);

	this.instance_73 = new lib.CachedBmp_391();
	this.instance_73.setTransform(61,-177.8,0.5,0.5);

	this.instance_74 = new lib.CachedBmp_873();
	this.instance_74.setTransform(51.75,-183.9,0.5,0.5);

	this.instance_75 = new lib.CachedBmp_389();
	this.instance_75.setTransform(-31.5,-75.05,0.5,0.5);

	this.instance_76 = new lib.CachedBmp_872();
	this.instance_76.setTransform(-41,-81.15,0.5,0.5);

	this.instance_77 = new lib.CachedBmp_405();
	this.instance_77.setTransform(-96.85,-178.55,0.5,0.5);

	this.instance_78 = new lib.CachedBmp_881();
	this.instance_78.setTransform(-108.6,-187.2,0.5,0.5);

	this.instance_79 = new lib.CachedBmp_880();
	this.instance_79.setTransform(-84.05,-265.65,0.5,0.5);

	this.instance_80 = new lib.CachedBmp_402();
	this.instance_80.setTransform(8.1,-232.55,0.5,0.5);

	this.instance_81 = new lib.CachedBmp_879();
	this.instance_81.setTransform(-0.95,-238.65,0.5,0.5);

	this.instance_82 = new lib.CachedBmp_400();
	this.instance_82.setTransform(61,-177.8,0.5,0.5);

	this.instance_83 = new lib.CachedBmp_878();
	this.instance_83.setTransform(51.75,-183.9,0.5,0.5);

	this.instance_84 = new lib.CachedBmp_398();
	this.instance_84.setTransform(-31.5,-75.05,0.5,0.5);

	this.instance_85 = new lib.CachedBmp_877();
	this.instance_85.setTransform(-41,-81.15,0.5,0.5);

	this.instance_86 = new lib.CachedBmp_414();
	this.instance_86.setTransform(-96.85,-178.55,0.5,0.5);

	this.instance_87 = new lib.CachedBmp_886();
	this.instance_87.setTransform(-106.1,-184.7,0.5,0.5);

	this.instance_88 = new lib.CachedBmp_885();
	this.instance_88.setTransform(-84.05,-265.65,0.5,0.5);

	this.instance_89 = new lib.CachedBmp_411();
	this.instance_89.setTransform(8.1,-232.55,0.5,0.5);

	this.instance_90 = new lib.CachedBmp_884();
	this.instance_90.setTransform(-0.95,-238.65,0.5,0.5);

	this.instance_91 = new lib.CachedBmp_409();
	this.instance_91.setTransform(61,-177.8,0.5,0.5);

	this.instance_92 = new lib.CachedBmp_883();
	this.instance_92.setTransform(51.75,-183.9,0.5,0.5);

	this.instance_93 = new lib.CachedBmp_407();
	this.instance_93.setTransform(-31.5,-75.05,0.5,0.5);

	this.instance_94 = new lib.CachedBmp_882();
	this.instance_94.setTransform(-41,-81.15,0.5,0.5);

	this.instance_95 = new lib.CachedBmp_423();
	this.instance_95.setTransform(-96.85,-178.55,0.5,0.5);

	this.instance_96 = new lib.CachedBmp_891();
	this.instance_96.setTransform(-106.1,-184.7,0.5,0.5);

	this.instance_97 = new lib.CachedBmp_890();
	this.instance_97.setTransform(-84.05,-265.65,0.5,0.5);

	this.instance_98 = new lib.CachedBmp_420();
	this.instance_98.setTransform(8.1,-232.55,0.5,0.5);

	this.instance_99 = new lib.CachedBmp_889();
	this.instance_99.setTransform(-0.95,-238.65,0.5,0.5);

	this.instance_100 = new lib.CachedBmp_418();
	this.instance_100.setTransform(61,-177.8,0.5,0.5);

	this.instance_101 = new lib.CachedBmp_888();
	this.instance_101.setTransform(51.75,-183.9,0.5,0.5);

	this.instance_102 = new lib.CachedBmp_416();
	this.instance_102.setTransform(-31.5,-75.05,0.5,0.5);

	this.instance_103 = new lib.CachedBmp_887();
	this.instance_103.setTransform(-41,-81.15,0.5,0.5);

	this.instance_104 = new lib.CachedBmp_432();
	this.instance_104.setTransform(-96.85,-178.55,0.5,0.5);

	this.instance_105 = new lib.CachedBmp_896();
	this.instance_105.setTransform(-106.1,-184.7,0.5,0.5);

	this.instance_106 = new lib.CachedBmp_895();
	this.instance_106.setTransform(-84.05,-265.65,0.5,0.5);

	this.instance_107 = new lib.CachedBmp_429();
	this.instance_107.setTransform(8.1,-232.55,0.5,0.5);

	this.instance_108 = new lib.CachedBmp_894();
	this.instance_108.setTransform(-0.95,-238.65,0.5,0.5);

	this.instance_109 = new lib.CachedBmp_427();
	this.instance_109.setTransform(61,-177.8,0.5,0.5);

	this.instance_110 = new lib.CachedBmp_893();
	this.instance_110.setTransform(49,-186.6,0.5,0.5);

	this.instance_111 = new lib.CachedBmp_425();
	this.instance_111.setTransform(-31.5,-75.05,0.5,0.5);

	this.instance_112 = new lib.CachedBmp_892();
	this.instance_112.setTransform(-41,-81.15,0.5,0.5);

	this.instance_113 = new lib.CachedBmp_441();
	this.instance_113.setTransform(-96.85,-178.55,0.5,0.5);

	this.instance_114 = new lib.CachedBmp_901();
	this.instance_114.setTransform(-106.1,-184.7,0.5,0.5);

	this.instance_115 = new lib.CachedBmp_900();
	this.instance_115.setTransform(-84.05,-265.65,0.5,0.5);

	this.instance_116 = new lib.CachedBmp_438();
	this.instance_116.setTransform(8.1,-232.55,0.5,0.5);

	this.instance_117 = new lib.CachedBmp_899();
	this.instance_117.setTransform(-0.95,-238.65,0.5,0.5);

	this.instance_118 = new lib.CachedBmp_436();
	this.instance_118.setTransform(61,-177.8,0.5,0.5);

	this.instance_119 = new lib.CachedBmp_898();
	this.instance_119.setTransform(51.75,-183.9,0.5,0.5);

	this.instance_120 = new lib.CachedBmp_434();
	this.instance_120.setTransform(-31.5,-75.05,0.5,0.5);

	this.instance_121 = new lib.CachedBmp_897();
	this.instance_121.setTransform(-41,-81.15,0.5,0.5);

	this.instance_122 = new lib.CachedBmp_450();
	this.instance_122.setTransform(-96.85,-178.55,0.5,0.5);

	this.instance_123 = new lib.CachedBmp_906();
	this.instance_123.setTransform(-106.1,-184.7,0.5,0.5);

	this.instance_124 = new lib.CachedBmp_905();
	this.instance_124.setTransform(-84.05,-265.65,0.5,0.5);

	this.instance_125 = new lib.CachedBmp_447();
	this.instance_125.setTransform(8.1,-232.55,0.5,0.5);

	this.instance_126 = new lib.CachedBmp_904();
	this.instance_126.setTransform(-0.95,-238.65,0.5,0.5);

	this.instance_127 = new lib.CachedBmp_445();
	this.instance_127.setTransform(61,-177.8,0.5,0.5);

	this.instance_128 = new lib.CachedBmp_903();
	this.instance_128.setTransform(51.75,-183.9,0.5,0.5);

	this.instance_129 = new lib.CachedBmp_443();
	this.instance_129.setTransform(-31.5,-75.05,0.5,0.5);

	this.instance_130 = new lib.CachedBmp_902();
	this.instance_130.setTransform(-41,-81.15,0.5,0.5);

	this.instance_131 = new lib.CachedBmp_459();
	this.instance_131.setTransform(-96.85,-178.55,0.5,0.5);

	this.instance_132 = new lib.CachedBmp_911();
	this.instance_132.setTransform(-106.1,-184.7,0.5,0.5);

	this.instance_133 = new lib.CachedBmp_910();
	this.instance_133.setTransform(-84.05,-265.65,0.5,0.5);

	this.instance_134 = new lib.CachedBmp_456();
	this.instance_134.setTransform(8.1,-232.55,0.5,0.5);

	this.instance_135 = new lib.CachedBmp_909();
	this.instance_135.setTransform(-0.95,-238.65,0.5,0.5);

	this.instance_136 = new lib.CachedBmp_454();
	this.instance_136.setTransform(61,-177.8,0.5,0.5);

	this.instance_137 = new lib.CachedBmp_908();
	this.instance_137.setTransform(51.75,-183.9,0.5,0.5);

	this.instance_138 = new lib.CachedBmp_452();
	this.instance_138.setTransform(-31.5,-75.05,0.5,0.5);

	this.instance_139 = new lib.CachedBmp_907();
	this.instance_139.setTransform(-43.5,-83.85,0.5,0.5);

	this.instance_140 = new lib.CachedBmp_468();
	this.instance_140.setTransform(-96.85,-178.55,0.5,0.5);

	this.instance_141 = new lib.CachedBmp_916();
	this.instance_141.setTransform(-106.1,-184.7,0.5,0.5);

	this.instance_142 = new lib.CachedBmp_915();
	this.instance_142.setTransform(-84.05,-265.65,0.5,0.5);

	this.instance_143 = new lib.CachedBmp_465();
	this.instance_143.setTransform(8.1,-232.55,0.5,0.5);

	this.instance_144 = new lib.CachedBmp_914();
	this.instance_144.setTransform(-0.95,-238.65,0.5,0.5);

	this.instance_145 = new lib.CachedBmp_463();
	this.instance_145.setTransform(61,-177.8,0.5,0.5);

	this.instance_146 = new lib.CachedBmp_913();
	this.instance_146.setTransform(51.75,-183.9,0.5,0.5);

	this.instance_147 = new lib.CachedBmp_461();
	this.instance_147.setTransform(-31.5,-75.05,0.5,0.5);

	this.instance_148 = new lib.CachedBmp_912();
	this.instance_148.setTransform(-41,-81.15,0.5,0.5);

	this.instance_149 = new lib.CachedBmp_477();
	this.instance_149.setTransform(-96.85,-178.55,0.5,0.5);

	this.instance_150 = new lib.CachedBmp_921();
	this.instance_150.setTransform(-106.1,-184.7,0.5,0.5);

	this.instance_151 = new lib.CachedBmp_920();
	this.instance_151.setTransform(-84.05,-265.65,0.5,0.5);

	this.instance_152 = new lib.CachedBmp_474();
	this.instance_152.setTransform(8.1,-232.55,0.5,0.5);

	this.instance_153 = new lib.CachedBmp_919();
	this.instance_153.setTransform(-0.95,-238.65,0.5,0.5);

	this.instance_154 = new lib.CachedBmp_472();
	this.instance_154.setTransform(61,-177.8,0.5,0.5);

	this.instance_155 = new lib.CachedBmp_918();
	this.instance_155.setTransform(51.75,-183.9,0.5,0.5);

	this.instance_156 = new lib.CachedBmp_470();
	this.instance_156.setTransform(-31.5,-75.05,0.5,0.5);

	this.instance_157 = new lib.CachedBmp_917();
	this.instance_157.setTransform(-41,-81.15,0.5,0.5);

	this.instance_158 = new lib.CachedBmp_486();
	this.instance_158.setTransform(-96.85,-178.55,0.5,0.5);

	this.instance_159 = new lib.CachedBmp_926();
	this.instance_159.setTransform(-106.1,-184.7,0.5,0.5);

	this.instance_160 = new lib.CachedBmp_925();
	this.instance_160.setTransform(-84.05,-265.65,0.5,0.5);

	this.instance_161 = new lib.CachedBmp_483();
	this.instance_161.setTransform(8.1,-232.55,0.5,0.5);

	this.instance_162 = new lib.CachedBmp_924();
	this.instance_162.setTransform(-0.95,-238.65,0.5,0.5);

	this.instance_163 = new lib.CachedBmp_481();
	this.instance_163.setTransform(61,-177.8,0.5,0.5);

	this.instance_164 = new lib.CachedBmp_923();
	this.instance_164.setTransform(51.75,-183.9,0.5,0.5);

	this.instance_165 = new lib.CachedBmp_479();
	this.instance_165.setTransform(-31.5,-75.05,0.5,0.5);

	this.instance_166 = new lib.CachedBmp_922();
	this.instance_166.setTransform(-41,-81.15,0.5,0.5);

	this.instance_167 = new lib.CachedBmp_495();
	this.instance_167.setTransform(-96.85,-178.55,0.5,0.5);

	this.instance_168 = new lib.CachedBmp_931();
	this.instance_168.setTransform(-106.1,-184.7,0.5,0.5);

	this.instance_169 = new lib.CachedBmp_930();
	this.instance_169.setTransform(-84.05,-265.65,0.5,0.5);

	this.instance_170 = new lib.CachedBmp_492();
	this.instance_170.setTransform(8.1,-232.55,0.5,0.5);

	this.instance_171 = new lib.CachedBmp_929();
	this.instance_171.setTransform(-0.95,-238.65,0.5,0.5);

	this.instance_172 = new lib.CachedBmp_490();
	this.instance_172.setTransform(61,-177.8,0.5,0.5);

	this.instance_173 = new lib.CachedBmp_928();
	this.instance_173.setTransform(51.75,-183.9,0.5,0.5);

	this.instance_174 = new lib.CachedBmp_488();
	this.instance_174.setTransform(-31.5,-75.05,0.5,0.5);

	this.instance_175 = new lib.CachedBmp_927();
	this.instance_175.setTransform(-41,-81.15,0.5,0.5);

	this.instance_176 = new lib.CachedBmp_504();
	this.instance_176.setTransform(-96.85,-178.55,0.5,0.5);

	this.instance_177 = new lib.CachedBmp_936();
	this.instance_177.setTransform(-106.1,-184.7,0.5,0.5);

	this.instance_178 = new lib.CachedBmp_935();
	this.instance_178.setTransform(-84.05,-265.65,0.5,0.5);

	this.instance_179 = new lib.CachedBmp_501();
	this.instance_179.setTransform(8.1,-232.55,0.5,0.5);

	this.instance_180 = new lib.CachedBmp_934();
	this.instance_180.setTransform(-0.95,-238.65,0.5,0.5);

	this.instance_181 = new lib.CachedBmp_499();
	this.instance_181.setTransform(61,-177.8,0.5,0.5);

	this.instance_182 = new lib.CachedBmp_933();
	this.instance_182.setTransform(51.75,-183.9,0.5,0.5);

	this.instance_183 = new lib.CachedBmp_497();
	this.instance_183.setTransform(-31.5,-75.05,0.5,0.5);

	this.instance_184 = new lib.CachedBmp_932();
	this.instance_184.setTransform(-41,-81.15,0.5,0.5);

	this.instance_185 = new lib.CachedBmp_513();
	this.instance_185.setTransform(-96.85,-178.55,0.5,0.5);

	this.instance_186 = new lib.CachedBmp_941();
	this.instance_186.setTransform(-106.1,-184.7,0.5,0.5);

	this.instance_187 = new lib.CachedBmp_940();
	this.instance_187.setTransform(-84.05,-265.65,0.5,0.5);

	this.instance_188 = new lib.CachedBmp_510();
	this.instance_188.setTransform(8.1,-232.55,0.5,0.5);

	this.instance_189 = new lib.CachedBmp_939();
	this.instance_189.setTransform(-0.95,-238.65,0.5,0.5);

	this.instance_190 = new lib.CachedBmp_508();
	this.instance_190.setTransform(61,-177.8,0.5,0.5);

	this.instance_191 = new lib.CachedBmp_938();
	this.instance_191.setTransform(51.75,-183.9,0.5,0.5);

	this.instance_192 = new lib.CachedBmp_506();
	this.instance_192.setTransform(-31.5,-75.05,0.5,0.5);

	this.instance_193 = new lib.CachedBmp_937();
	this.instance_193.setTransform(-41,-81.15,0.5,0.5);

	this.instance_194 = new lib.CachedBmp_522();
	this.instance_194.setTransform(-96.85,-178.55,0.5,0.5);

	this.instance_195 = new lib.CachedBmp_946();
	this.instance_195.setTransform(-106.1,-184.7,0.5,0.5);

	this.instance_196 = new lib.CachedBmp_945();
	this.instance_196.setTransform(-84.05,-265.65,0.5,0.5);

	this.instance_197 = new lib.CachedBmp_519();
	this.instance_197.setTransform(8.1,-232.55,0.5,0.5);

	this.instance_198 = new lib.CachedBmp_944();
	this.instance_198.setTransform(-0.95,-238.65,0.5,0.5);

	this.instance_199 = new lib.CachedBmp_517();
	this.instance_199.setTransform(61,-177.8,0.5,0.5);

	this.instance_200 = new lib.CachedBmp_943();
	this.instance_200.setTransform(51.75,-183.9,0.5,0.5);

	this.instance_201 = new lib.CachedBmp_515();
	this.instance_201.setTransform(-31.5,-75.05,0.5,0.5);

	this.instance_202 = new lib.CachedBmp_942();
	this.instance_202.setTransform(-41,-81.15,0.5,0.5);

	this.instance_203 = new lib.CachedBmp_531();
	this.instance_203.setTransform(-96.85,-178.55,0.5,0.5);

	this.instance_204 = new lib.CachedBmp_951();
	this.instance_204.setTransform(-106.1,-184.7,0.5,0.5);

	this.instance_205 = new lib.CachedBmp_950();
	this.instance_205.setTransform(-84.05,-265.65,0.5,0.5);

	this.instance_206 = new lib.CachedBmp_528();
	this.instance_206.setTransform(8.1,-232.55,0.5,0.5);

	this.instance_207 = new lib.CachedBmp_949();
	this.instance_207.setTransform(-0.95,-238.65,0.5,0.5);

	this.instance_208 = new lib.CachedBmp_526();
	this.instance_208.setTransform(61,-177.8,0.5,0.5);

	this.instance_209 = new lib.CachedBmp_948();
	this.instance_209.setTransform(51.75,-183.9,0.5,0.5);

	this.instance_210 = new lib.CachedBmp_524();
	this.instance_210.setTransform(-31.5,-75.05,0.5,0.5);

	this.instance_211 = new lib.CachedBmp_947();
	this.instance_211.setTransform(-41,-81.15,0.5,0.5);

	this.instance_212 = new lib.CachedBmp_540();
	this.instance_212.setTransform(-96.85,-178.55,0.5,0.5);

	this.instance_213 = new lib.CachedBmp_956();
	this.instance_213.setTransform(-106.1,-184.7,0.5,0.5);

	this.instance_214 = new lib.CachedBmp_955();
	this.instance_214.setTransform(-84.05,-265.65,0.5,0.5);

	this.instance_215 = new lib.CachedBmp_537();
	this.instance_215.setTransform(8.1,-232.55,0.5,0.5);

	this.instance_216 = new lib.CachedBmp_954();
	this.instance_216.setTransform(-0.95,-238.65,0.5,0.5);

	this.instance_217 = new lib.CachedBmp_535();
	this.instance_217.setTransform(61,-177.8,0.5,0.5);

	this.instance_218 = new lib.CachedBmp_953();
	this.instance_218.setTransform(51.75,-183.9,0.5,0.5);

	this.instance_219 = new lib.CachedBmp_533();
	this.instance_219.setTransform(-31.5,-75.05,0.5,0.5);

	this.instance_220 = new lib.CachedBmp_952();
	this.instance_220.setTransform(-41,-81.15,0.5,0.5);

	this.instance_221 = new lib.CachedBmp_549();
	this.instance_221.setTransform(-96.85,-178.55,0.5,0.5);

	this.instance_222 = new lib.CachedBmp_961();
	this.instance_222.setTransform(-106.1,-184.7,0.5,0.5);

	this.instance_223 = new lib.CachedBmp_960();
	this.instance_223.setTransform(-84.05,-265.65,0.5,0.5);

	this.instance_224 = new lib.CachedBmp_546();
	this.instance_224.setTransform(8.1,-232.55,0.5,0.5);

	this.instance_225 = new lib.CachedBmp_959();
	this.instance_225.setTransform(-5.4,-243.1,0.5,0.5);

	this.instance_226 = new lib.CachedBmp_544();
	this.instance_226.setTransform(61,-177.8,0.5,0.5);

	this.instance_227 = new lib.CachedBmp_958();
	this.instance_227.setTransform(51.75,-183.9,0.5,0.5);

	this.instance_228 = new lib.CachedBmp_542();
	this.instance_228.setTransform(-31.5,-75.05,0.5,0.5);

	this.instance_229 = new lib.CachedBmp_957();
	this.instance_229.setTransform(-41,-81.15,0.5,0.5);

	this.instance_230 = new lib.CachedBmp_558();
	this.instance_230.setTransform(-96.85,-178.55,0.5,0.5);

	this.instance_231 = new lib.CachedBmp_966();
	this.instance_231.setTransform(-106.1,-184.7,0.5,0.5);

	this.instance_232 = new lib.CachedBmp_965();
	this.instance_232.setTransform(-84.05,-265.65,0.5,0.5);

	this.instance_233 = new lib.CachedBmp_555();
	this.instance_233.setTransform(8.1,-232.55,0.5,0.5);

	this.instance_234 = new lib.CachedBmp_964();
	this.instance_234.setTransform(-0.8,-238.55,0.5,0.5);

	this.instance_235 = new lib.CachedBmp_553();
	this.instance_235.setTransform(61,-177.8,0.5,0.5);

	this.instance_236 = new lib.CachedBmp_963();
	this.instance_236.setTransform(51.75,-183.9,0.5,0.5);

	this.instance_237 = new lib.CachedBmp_551();
	this.instance_237.setTransform(-31.5,-75.05,0.5,0.5);

	this.instance_238 = new lib.CachedBmp_962();
	this.instance_238.setTransform(-41,-81.15,0.5,0.5);

	this.timeline.addTween(cjs.Tween.get({}).to({state:[{t:this.instance_58},{t:this.instance_57},{t:this.instance_56},{t:this.instance_55},{t:this.instance_54},{t:this.instance_53},{t:this.instance_52},{t:this.instance_51},{t:this.instance_50}]}).to({state:[{t:this.instance_67},{t:this.instance_66},{t:this.instance_65},{t:this.instance_64},{t:this.instance_63},{t:this.instance_62},{t:this.instance_61},{t:this.instance_60},{t:this.instance_59}]},20).to({state:[{t:this.instance_76},{t:this.instance_75},{t:this.instance_74},{t:this.instance_73},{t:this.instance_72},{t:this.instance_71},{t:this.instance_70},{t:this.instance_69},{t:this.instance_68}]},51).to({state:[{t:this.instance_85},{t:this.instance_84},{t:this.instance_83},{t:this.instance_82},{t:this.instance_81},{t:this.instance_80},{t:this.instance_79},{t:this.instance_78},{t:this.instance_77}]},2).to({state:[{t:this.instance_94},{t:this.instance_93},{t:this.instance_92},{t:this.instance_91},{t:this.instance_90},{t:this.instance_89},{t:this.instance_88},{t:this.instance_87},{t:this.instance_86}]},2).to({state:[{t:this.instance_103},{t:this.instance_102},{t:this.instance_101},{t:this.instance_100},{t:this.instance_99},{t:this.instance_98},{t:this.instance_97},{t:this.instance_96},{t:this.instance_95}]},51).to({state:[{t:this.instance_112},{t:this.instance_111},{t:this.instance_110},{t:this.instance_109},{t:this.instance_108},{t:this.instance_107},{t:this.instance_106},{t:this.instance_105},{t:this.instance_104}]},2).to({state:[{t:this.instance_121},{t:this.instance_120},{t:this.instance_119},{t:this.instance_118},{t:this.instance_117},{t:this.instance_116},{t:this.instance_115},{t:this.instance_114},{t:this.instance_113}]},2).to({state:[{t:this.instance_130},{t:this.instance_129},{t:this.instance_128},{t:this.instance_127},{t:this.instance_126},{t:this.instance_125},{t:this.instance_124},{t:this.instance_123},{t:this.instance_122}]},30).to({state:[{t:this.instance_139},{t:this.instance_138},{t:this.instance_137},{t:this.instance_136},{t:this.instance_135},{t:this.instance_134},{t:this.instance_133},{t:this.instance_132},{t:this.instance_131}]},2).to({state:[{t:this.instance_148},{t:this.instance_147},{t:this.instance_146},{t:this.instance_145},{t:this.instance_144},{t:this.instance_143},{t:this.instance_142},{t:this.instance_141},{t:this.instance_140}]},2).to({state:[{t:this.instance_157},{t:this.instance_156},{t:this.instance_155},{t:this.instance_154},{t:this.instance_153},{t:this.instance_152},{t:this.instance_151},{t:this.instance_150},{t:this.instance_149}]},135).to({state:[{t:this.instance_166},{t:this.instance_165},{t:this.instance_164},{t:this.instance_163},{t:this.instance_162},{t:this.instance_161},{t:this.instance_160},{t:this.instance_159},{t:this.instance_158}]},3).to({state:[{t:this.instance_175},{t:this.instance_174},{t:this.instance_173},{t:this.instance_172},{t:this.instance_171},{t:this.instance_170},{t:this.instance_169},{t:this.instance_168},{t:this.instance_167}]},2).to({state:[{t:this.instance_184},{t:this.instance_183},{t:this.instance_182},{t:this.instance_181},{t:this.instance_180},{t:this.instance_179},{t:this.instance_178},{t:this.instance_177},{t:this.instance_176}]},3).to({state:[{t:this.instance_193},{t:this.instance_192},{t:this.instance_191},{t:this.instance_190},{t:this.instance_189},{t:this.instance_188},{t:this.instance_187},{t:this.instance_186},{t:this.instance_185}]},3).to({state:[{t:this.instance_202},{t:this.instance_201},{t:this.instance_200},{t:this.instance_199},{t:this.instance_198},{t:this.instance_197},{t:this.instance_196},{t:this.instance_195},{t:this.instance_194}]},4).to({state:[{t:this.instance_211},{t:this.instance_210},{t:this.instance_209},{t:this.instance_208},{t:this.instance_207},{t:this.instance_206},{t:this.instance_205},{t:this.instance_204},{t:this.instance_203}]},6).to({state:[{t:this.instance_220},{t:this.instance_219},{t:this.instance_218},{t:this.instance_217},{t:this.instance_216},{t:this.instance_215},{t:this.instance_214},{t:this.instance_213},{t:this.instance_212}]},13).to({state:[{t:this.instance_229},{t:this.instance_228},{t:this.instance_227},{t:this.instance_226},{t:this.instance_225},{t:this.instance_224},{t:this.instance_223},{t:this.instance_222},{t:this.instance_221}]},2).to({state:[{t:this.instance_238},{t:this.instance_237},{t:this.instance_236},{t:this.instance_235},{t:this.instance_234},{t:this.instance_233},{t:this.instance_232},{t:this.instance_231},{t:this.instance_230}]},2).wait(337));

	// rails
	this.instance_239 = new lib.CachedBmp_559();
	this.instance_239.setTransform(-95.2,-243.7,0.5,0.5);

	this.instance_240 = new lib.CachedBmp_560();
	this.instance_240.setTransform(-95.2,-243.7,0.5,0.5);

	this.instance_241 = new lib.CachedBmp_561();
	this.instance_241.setTransform(-95.2,-243.7,0.5,0.5);

	this.instance_242 = new lib.CachedBmp_562();
	this.instance_242.setTransform(-95.2,-243.7,0.5,0.5);

	this.instance_243 = new lib.CachedBmp_563();
	this.instance_243.setTransform(-95.2,-243.7,0.5,0.5);

	this.instance_244 = new lib.CachedBmp_564();
	this.instance_244.setTransform(-95.2,-243.7,0.5,0.5);

	this.instance_245 = new lib.CachedBmp_565();
	this.instance_245.setTransform(-95.2,-243.7,0.5,0.5);

	this.instance_246 = new lib.CachedBmp_566();
	this.instance_246.setTransform(-95.2,-243.7,0.5,0.5);

	this.instance_247 = new lib.CachedBmp_567();
	this.instance_247.setTransform(-95.2,-243.7,0.5,0.5);

	this.instance_248 = new lib.CachedBmp_568();
	this.instance_248.setTransform(-95.2,-243.7,0.5,0.5);

	this.instance_249 = new lib.CachedBmp_569();
	this.instance_249.setTransform(-95.2,-243.7,0.5,0.5);

	this.instance_250 = new lib.CachedBmp_570();
	this.instance_250.setTransform(-95.2,-243.7,0.5,0.5);

	this.instance_251 = new lib.CachedBmp_571();
	this.instance_251.setTransform(-95.2,-243.7,0.5,0.5);

	this.instance_252 = new lib.CachedBmp_572();
	this.instance_252.setTransform(-95.2,-243.7,0.5,0.5);

	this.instance_253 = new lib.CachedBmp_573();
	this.instance_253.setTransform(-95.2,-243.7,0.5,0.5);

	this.instance_254 = new lib.CachedBmp_574();
	this.instance_254.setTransform(-95.2,-243.7,0.5,0.5);

	this.instance_255 = new lib.CachedBmp_575();
	this.instance_255.setTransform(-95.2,-243.7,0.5,0.5);

	this.instance_256 = new lib.CachedBmp_576();
	this.instance_256.setTransform(-95.2,-243.7,0.5,0.5);

	this.instance_257 = new lib.CachedBmp_577();
	this.instance_257.setTransform(-95.2,-243.7,0.5,0.5);

	this.instance_258 = new lib.CachedBmp_578();
	this.instance_258.setTransform(-95.2,-243.7,0.5,0.5);

	this.instance_259 = new lib.CachedBmp_579();
	this.instance_259.setTransform(-95.2,-243.7,0.5,0.5);

	this.instance_260 = new lib.CachedBmp_580();
	this.instance_260.setTransform(-95.2,-243.7,0.5,0.5);

	this.instance_261 = new lib.CachedBmp_581();
	this.instance_261.setTransform(-95.2,-243.7,0.5,0.5);

	this.instance_262 = new lib.CachedBmp_582();
	this.instance_262.setTransform(-95.2,-243.7,0.5,0.5);

	this.timeline.addTween(cjs.Tween.get({}).to({state:[{t:this.instance_239}]}).to({state:[{t:this.instance_240}]},20).to({state:[{t:this.instance_241}]},55).to({state:[{t:this.instance_242}]},1).to({state:[{t:this.instance_243}]},1).to({state:[{t:this.instance_244}]},1).to({state:[{t:this.instance_245}]},52).to({state:[{t:this.instance_246}]},32).to({state:[{t:this.instance_247}]},2).to({state:[{t:this.instance_248}]},1).to({state:[{t:this.instance_249}]},2).to({state:[{t:this.instance_250}]},2).to({state:[{t:this.instance_251}]},116).to({state:[{t:this.instance_252}]},8).to({state:[{t:this.instance_253}]},9).to({state:[{t:this.instance_254}]},36).to({state:[{t:this.instance_255}]},3).to({state:[{t:this.instance_256}]},3).to({state:[{t:this.instance_257}]},2).to({state:[{t:this.instance_258}]},3).to({state:[{t:this.instance_259}]},4).to({state:[{t:this.instance_260}]},2).to({state:[{t:this.instance_261}]},3).to({state:[{t:this.instance_262}]},79).wait(237));

	// Botó_play
	this.play_btn = new lib.PlayButton();
	this.play_btn.name = "play_btn";
	this.play_btn.setTransform(-30.2,231.25);
	new cjs.ButtonHelper(this.play_btn, 0, 1, 1);

	this.timeline.addTween(cjs.Tween.get(this.play_btn).wait(674));

	// palanques
	this.instance_263 = new lib.CachedBmp_583();
	this.instance_263.setTransform(-98.75,31.25,0.5,0.5);

	this.instance_264 = new lib.CachedBmp_584();
	this.instance_264.setTransform(-98.75,31.25,0.5,0.5);

	this.instance_265 = new lib.Tween7("synched",0);
	this.instance_265.setTransform(-25.55,42.05);
	this.instance_265._off = true;

	this.instance_266 = new lib.Tween8("synched",0);
	this.instance_266.setTransform(-25.25,47);
	this.instance_266._off = true;

	this.timeline.addTween(cjs.Tween.get({}).to({state:[{t:this.instance_263}]}).to({state:[{t:this.instance_264}]},20).to({state:[{t:this.instance_265}]},58).to({state:[{t:this.instance_265}]},1).to({state:[{t:this.instance_266}]},1).to({state:[{t:this.instance_266}]},1).to({state:[{t:this.instance_266}]},28).to({state:[{t:this.instance_266}]},4).to({state:[{t:this.instance_265}]},105).to({state:[{t:this.instance_265}]},1).to({state:[{t:this.instance_266}]},1).to({state:[{t:this.instance_266}]},1).to({state:[{t:this.instance_265}]},31).to({state:[{t:this.instance_265}]},4).to({state:[{t:this.instance_266}]},3).wait(415));
	this.timeline.addTween(cjs.Tween.get(this.instance_265).wait(78).to({_off:false},0).wait(1).to({startPosition:0},0).to({_off:true},1).wait(138).to({_off:false},0).wait(1).to({startPosition:0},0).to({_off:true},1).wait(32).to({_off:false},0).wait(4).to({startPosition:0},0).to({_off:true},3).wait(415));
	this.timeline.addTween(cjs.Tween.get(this.instance_266).wait(80).to({_off:false},0).wait(1).to({x:-24.75},0).wait(28).to({startPosition:0},0).wait(4).to({startPosition:0},0).to({_off:true},105).wait(2).to({_off:false,x:-25.25},0).wait(1).to({x:-24.75},0).to({_off:true},31).wait(7).to({_off:false,x:-25.25},0).wait(415));

	// palanca_dreta
	this.shape_133 = new cjs.Shape();
	this.shape_133.graphics.f("#FFFFFF").s().p("AkQBpQgLgGgDgMQgDgNAGgLQAGgKALgEIHgiaQAXgIAVAMQAWAMAGAXQAGAXgMAVQgNAUgYAFIntBqIgHAAQgIAAgHgEgADfhIQgJACgFAIQgEAIACAJQADAJAHAFQAIAEAJgCQAJgCAFgJQAFgIgDgIQgCgJgIgFQgGgDgGAAIgFABg");
	this.shape_133.setTransform(43.75,38.3,0.9999,0.9999,-1.142,0,0,24.4,-3.9);

	this.instance_267 = new lib.Tween12("synched",0);
	this.instance_267.setTransform(21.9,49.2);

	this.shape_134 = new cjs.Shape();
	this.shape_134.graphics.f("#FFFFFF").s().p("Aj8CUQgMgEgFgLQgGgMAFgMQAEgLAKgGIG+jqQAWgMAWAIQAYAJAJAVQAKAWgIAWQgJAXgXAJInTC8QgGACgFAAQgGAAgFgCgADMhwQgIAFgEAIQgCAJADAJQAFAIAIAEQAJACAIgDQAIgEAEgJQADgJgEgIQgEgJgIgDIgJgBIgJABg");
	this.shape_134.setTransform(21.0015,45.7925);
	this.shape_134._off = true;

	this.timeline.addTween(cjs.Tween.get({}).to({state:[{t:this.shape_133}]}).to({state:[{t:this.shape_133}]},20).to({state:[{t:this.instance_267,p:{regX:0,regY:0,rotation:0,x:21.9,y:49.2}}]},95).to({state:[{t:this.instance_267,p:{regX:19.6,regY:-12.3,rotation:14.9992,x:41.5,y:36.85}}]},4).to({state:[{t:this.shape_134}]},24).to({state:[{t:this.shape_134}]},5).to({state:[{t:this.shape_134}]},253).to({state:[{t:this.shape_134}]},5).wait(268));
	this.timeline.addTween(cjs.Tween.get(this.shape_134).wait(143).to({_off:false},0).wait(5).to({scaleX:0.9997,scaleY:0.9997,rotation:8.4523,x:19.7384,y:42.3177},0).wait(253).to({scaleX:1,scaleY:1,rotation:0,x:21.0015,y:45.7925},0).wait(5).to({scaleX:0.9997,scaleY:0.9997,rotation:8.4517,x:19.7385,y:42.316},0).wait(268));

	// Roda_esquerra1
	this.instance_268 = new lib.Roda_esquerra();
	this.instance_268.setTransform(-88.1,100.75,1,1,0,0,0,0.1,0);

	this.timeline.addTween(cjs.Tween.get(this.instance_268).to({rotation:11880},34).wait(640));

	// Roda_dreta
	this.instance_269 = new lib.Roda_dreta();
	this.instance_269.setTransform(34.45,101.05);

	this.timeline.addTween(cjs.Tween.get(this.instance_269).to({rotation:-11880},34).wait(640));

	this._renderFirstFrame();

}).prototype = p = new cjs.MovieClip();
p.nominalBounds = new cjs.Rectangle(-984.4,-334.8,1129.4,664.5);


// stage content:
(lib.pinball_def = function(mode,startPosition,loop,reversed) {
if (loop == null) { loop = true; }
if (reversed == null) { reversed = false; }
	var props = new Object();
	props.mode = mode;
	props.startPosition = startPosition;
	props.labels = {};
	props.loop = loop;
	props.reversed = reversed;
	cjs.MovieClip.apply(this,[props]);

	// Pinball_scene
	this.instance = new lib.Pinballscene();
	this.instance.setTransform(1009.6,351.65);

	this.timeline.addTween(cjs.Tween.get(this.instance).wait(1));

	// score
	this.instance_1 = new lib.text1();
	this.instance_1.setTransform(153.25,293.6);

	this.instance_2 = new lib.CachedBmp_321();
	this.instance_2.setTransform(88.3,119.8,0.5,0.5);

	this.instance_3 = new lib.CachedBmp_320();
	this.instance_3.setTransform(754.2,208.65,0.5,0.5);

	this.instance_4 = new lib.CachedBmp_319();
	this.instance_4.setTransform(756.9,360.75,0.5,0.5);

	this.instance_5 = new lib.CachedBmp_827();
	this.instance_5.setTransform(102.85,167.65,0.5,0.5);

	this.instance_6 = new lib.CachedBmp_317();
	this.instance_6.setTransform(588.4,361,0.5,0.5);

	this.instance_7 = new lib.CachedBmp_316();
	this.instance_7.setTransform(451.1,361.15,0.5,0.5);

	this.instance_8 = new lib.CachedBmp_315();
	this.instance_8.setTransform(319.05,361,0.5,0.5);

	this.instance_9 = new lib.CachedBmp_826();
	this.instance_9.setTransform(316.1,314.75,0.5,0.5);

	this.instance_10 = new lib.CachedBmp_313();
	this.instance_10.setTransform(184.7,361,0.5,0.5);

	this.instance_11 = new lib.CachedBmp_825();
	this.instance_11.setTransform(41.2,179.85,0.5,0.5);

	this.instance_12 = new lib.CachedBmp_311();
	this.instance_12.setTransform(687.9,144.35,0.5,0.5);

	this.instance_13 = new lib.CachedBmp_310();
	this.instance_13.setTransform(511.55,142.5,0.5,0.5);

	this.instance_14 = new lib.CachedBmp_309();
	this.instance_14.setTransform(365.4,142.5,0.5,0.5);

	this.instance_15 = new lib.CachedBmp_308();
	this.instance_15.setTransform(240.25,142.5,0.5,0.5);

	this.instance_16 = new lib.CachedBmp_307();
	this.instance_16.setTransform(104.1,142.5,0.5,0.5);

	this.instance_17 = new lib.CachedBmp_824();
	this.instance_17.setTransform(102.5,168.2,0.5,0.5);

	this.instance_18 = new lib.CachedBmp_305();
	this.instance_18.setTransform(585.75,207.5,0.5,0.5);

	this.instance_19 = new lib.CachedBmp_304();
	this.instance_19.setTransform(583.4,162.1,0.5,0.5);

	this.instance_20 = new lib.CachedBmp_303();
	this.instance_20.setTransform(454.25,207.7,0.5,0.5);

	this.instance_21 = new lib.CachedBmp_302();
	this.instance_21.setTransform(448.05,162.1,0.5,0.5);

	this.instance_22 = new lib.CachedBmp_301();
	this.instance_22.setTransform(318.45,207.5,0.5,0.5);

	this.instance_23 = new lib.CachedBmp_300();
	this.instance_23.setTransform(316.1,162.1,0.5,0.5);

	this.instance_24 = new lib.CachedBmp_299();
	this.instance_24.setTransform(187.55,207.5,0.5,0.5);

	this.instance_25 = new lib.CachedBmp_823();
	this.instance_25.setTransform(34.6,37.4,0.5,0.5);

	this.timeline.addTween(cjs.Tween.get({}).to({state:[{t:this.instance_25},{t:this.instance_24},{t:this.instance_23},{t:this.instance_22},{t:this.instance_21},{t:this.instance_20},{t:this.instance_19},{t:this.instance_18},{t:this.instance_17},{t:this.instance_16},{t:this.instance_15},{t:this.instance_14},{t:this.instance_13},{t:this.instance_12},{t:this.instance_11},{t:this.instance_10},{t:this.instance_9},{t:this.instance_8},{t:this.instance_7},{t:this.instance_6},{t:this.instance_5},{t:this.instance_4},{t:this.instance_3},{t:this.instance_2},{t:this.instance_1}]}).wait(1));

	// Score_A
	this.instance_26 = new lib.CachedBmp_323();
	this.instance_26.setTransform(89.3,162.1,0.5,0.5);

	this.instance_27 = new lib.CachedBmp_322();
	this.instance_27.setTransform(752.9,163,0.5,0.5);

	this.timeline.addTween(cjs.Tween.get({}).to({state:[{t:this.instance_27},{t:this.instance_26}]}).wait(1));

	// fons_pinball
	this.instance_28 = new lib.ClipGroup();
	this.instance_28.setTransform(982.65,319,1,1,0,0,0,145.6,278);

	this.timeline.addTween(cjs.Tween.get(this.instance_28).wait(1));

	// marc
	this.instance_29 = new lib.CachedBmp_324();
	this.instance_29.setTransform(-10.7,-2.55,0.5,0.5);

	this.timeline.addTween(cjs.Tween.get(this.instance_29).wait(1));

	this._renderFirstFrame();

}).prototype = p = new lib.AnMovieClip();
p.nominalBounds = new cjs.Rectangle(574.3,327.5,597,335);
// library properties:
lib.properties = {
	id: '41A9D3CD1378404DA3171B77BB17C426',
	width: 1170,
	height: 660,
	fps: 24,
	color: "#FFFFFF",
	opacity: 1.00,
	webfonts: {},
	manifest: [
		{src:"images_pinball/CachedBmp_324.png", id:"CachedBmp_324"},
		{src:"images_pinball/pinball_def_atlas_1.png", id:"pinball_def_atlas_1"},
		{src:"images_pinball/pinball_def_atlas_2.png", id:"pinball_def_atlas_2"},
		{src:"images_pinball/pinball_def_atlas_3.png", id:"pinball_def_atlas_3"}
	],
	preloads: []
};



// bootstrap callback support:

(lib.Stage = function(canvas) {
	createjs.Stage.call(this, canvas);
}).prototype = p = new createjs.Stage();

p.setAutoPlay = function(autoPlay) {
	this.tickEnabled = autoPlay;
}
p.play = function() { this.tickEnabled = true; this.getChildAt(0).gotoAndPlay(this.getTimelinePosition()) }
p.stop = function(ms) { if(ms) this.seek(ms); this.tickEnabled = false; }
p.seek = function(ms) { this.tickEnabled = true; this.getChildAt(0).gotoAndStop(lib.properties.fps * ms / 1000); }
p.getDuration = function() { return this.getChildAt(0).totalFrames / lib.properties.fps * 1000; }

p.getTimelinePosition = function() { return this.getChildAt(0).currentFrame / lib.properties.fps * 1000; }

an.bootcompsLoaded = an.bootcompsLoaded || [];
if(!an.bootstrapListeners) {
	an.bootstrapListeners=[];
}

an.bootstrapCallback=function(fnCallback) {
	an.bootstrapListeners.push(fnCallback);
	if(an.bootcompsLoaded.length > 0) {
		for(var i=0; i<an.bootcompsLoaded.length; ++i) {
			fnCallback(an.bootcompsLoaded[i]);
		}
	}
};

an.compositions = an.compositions || {};
an.compositions['41A9D3CD1378404DA3171B77BB17C426'] = {
	getStage: function() { return exportRoot.stage; },
	getLibrary: function() { return lib; },
	getSpriteSheet: function() { return ss; },
	getImages: function() { return img; }
};

an.compositionLoaded = function(id) {
	an.bootcompsLoaded.push(id);
	for(var j=0; j<an.bootstrapListeners.length; j++) {
		an.bootstrapListeners[j](id);
	}
}

an.getComposition = function(id) {
	return an.compositions[id];
}


an.makeResponsive = function(isResp, respDim, isScale, scaleType, domContainers) {		
	var lastW, lastH, lastS=1;		
	window.addEventListener('resize', resizeCanvas);		
	resizeCanvas();		
	function resizeCanvas() {			
		var w = lib.properties.width, h = lib.properties.height;			
		var iw = window.innerWidth, ih=window.innerHeight;			
		var pRatio = window.devicePixelRatio || 1, xRatio=iw/w, yRatio=ih/h, sRatio=1;			
		if(isResp) {                
			if((respDim=='width'&&lastW==iw) || (respDim=='height'&&lastH==ih)) {                    
				sRatio = lastS;                
			}				
			else if(!isScale) {					
				if(iw<w || ih<h)						
					sRatio = Math.min(xRatio, yRatio);				
			}				
			else if(scaleType==1) {					
				sRatio = Math.min(xRatio, yRatio);				
			}				
			else if(scaleType==2) {					
				sRatio = Math.max(xRatio, yRatio);				
			}			
		}
		domContainers[0].width = w * pRatio * sRatio;			
		domContainers[0].height = h * pRatio * sRatio;
		domContainers.forEach(function(container) {				
			container.style.width = w * sRatio + 'px';				
			container.style.height = h * sRatio + 'px';			
		});
		stage.scaleX = pRatio*sRatio;			
		stage.scaleY = pRatio*sRatio;
		lastW = iw; lastH = ih; lastS = sRatio;            
		stage.tickOnUpdate = false;            
		stage.update();            
		stage.tickOnUpdate = true;		
	}
}
an.handleSoundStreamOnTick = function(event) {
	if(!event.paused){
		var stageChild = stage.getChildAt(0);
		if(!stageChild.paused || stageChild.ignorePause){
			stageChild.syncStreamSounds();
		}
	}
}
an.handleFilterCache = function(event) {
	if(!event.paused){
		var target = event.target;
		if(target){
			if(target.filterCacheList){
				for(var index = 0; index < target.filterCacheList.length ; index++){
					var cacheInst = target.filterCacheList[index];
					if((cacheInst.startFrame <= target.currentFrame) && (target.currentFrame <= cacheInst.endFrame)){
						cacheInst.instance.cache(cacheInst.x, cacheInst.y, cacheInst.w, cacheInst.h);
					}
				}
			}
		}
	}
}


})(createjs = createjs||{}, AdobeAn = AdobeAn||{});
var createjs, AdobeAn;