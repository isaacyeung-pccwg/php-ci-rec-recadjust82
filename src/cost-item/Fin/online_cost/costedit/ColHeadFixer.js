var ColHeadFixer = {	// Author: Kavis Yiu @ kkwyiu@pccwglobal.com
	$table: null,		// the jQuery object of target table
	offset: null,		// the table original offset = {top: ?, left: ?}
	margin: [0, 0],		// the table original margin = [top, left]
	timer: null,		// timer use to resize the fixed table
	pivotIndex: 1,		// the number of freezed column
	$fixCorner: null,	// the jQuery object of fixed corner
	$fixColumn: null,	// the jQuery object of fixed column
	$fixHeader: null,	// the jQuery object of fixed header
	createFixCorner: function($tr) {
		$tr = ColHeadFixer.$fixColumn.find("tr").first().clone();
		
		$tr.find("a").remove();
		
		// re-freeze the column
		$tr.children().click(function() {
			ColHeadFixer.createFixPanels($(this).index() + 1);
		});
		
		// display the fixed corner
		this.$table.before(
			this.$fixCorner = $('<table id="fixCorner" class="fixTable" style="background-color:'+ColHeadFixer.$fixHeader.css("background-color")+'" border="0" cellpadding="0" cellspacing="1"></table>').append($tr)
		);
		
		// bind scroll handler
		$(document).scroll(function() {
			if (ColHeadFixer.$fixCorner) {
				ColHeadFixer.$fixCorner.css({// update the freezed header, corner, column position
					left: ColHeadFixer.$fixColumn.css("left", ($(this).scrollLeft() > ColHeadFixer.offset.left)? ($(this).scrollLeft()-ColHeadFixer.margin[1])+"px": "auto").css("left"), 
					top: ($(this).scrollTop() > ColHeadFixer.offset.top? $(this).scrollTop()+"px": "auto"),
					marginTop: ($(this).scrollTop() > ColHeadFixer.offset.top? 0: ColHeadFixer.margin[0])
				});
			}
		}).scroll();
	},
	createFixColumn: function($tr, trLength) {
		// create a new fixed column
		this.$fixColumn = $('<table id="fixColumn" class="fixTable" border="0" cellpadding="0" cellspacing="1"></table>');
		
		// set the width & height of each cells
		$tr = this.$table.find("tr");
		trLength = $tr.length;
		
		$tr.each(function(n, v, $tr, $td) {
			if (trLength < n + 3) {
				return
			}
			
			$tr = $('<tr style="height:'+$(v).height()+'px"></tr>');
			$td = $(v).children(":lt("+ColHeadFixer.pivotIndex+")");
			
			$td.clone().each(function(i, e) {
				ColHeadFixer.$fixColumn.append($tr.addClass($(v).attr("class")).append($(e).css("width", $($td.get(i)).width()+"px")));
			});
		});
		
		this.$fixColumn.find("input, select").remove();
		
		// display the fixed column
		this.$table.before(this.$fixColumn);
	},
	createFixHeader: function($tr, $header, $td, trHeight) {
		$tr = this.$table.find("tr").first();
		$header = $tr.clone();
		$td = $tr.children();
		trHeight = $tr.height();
		
		$header.find("input, select, a").remove();
		
		// set the width & height of each cells
		$header.children().each(function(i, v) {
			$(v).css({width: $($td.get(i)).width()+"px", height: trHeight+"px"});
		}).click(function() {
			ColHeadFixer.createFixPanels($(this).index() + 1);
		});
		
		// display the fixed header
		this.$table.before(
			this.$fixHeader = $('<table id="fixHeader" class="fixTable" style="width:'+$tr.width()+'px" border="0" cellpadding="0" cellspacing="1"></table>').append($header)
		);
	},
	removeFixPanels: function() {
		if (this.$fixHeader) {
			this.$fixHeader.remove();
			this.$fixHeader = null;
		}
		
		if (this.$fixColumn) {
			this.$fixColumn.remove();
			this.$fixColumn = null;
		}
		
		if (this.$fixCorner) {
			this.$fixCorner.remove();
			this.$fixCorner = null;
		}
	},
	createFixPanels: function(pivotIndex) {
		if (pivotIndex) {
			if (this.$table.find("tr").first().children().length < pivotIndex) {
				console.log("Pivot position invalid");
				return;
			}
			
			this.pivotIndex = pivotIndex;
		}
		
		this.removeFixPanels();
		
		this.createFixHeader();
		
		this.createFixColumn();
		
		this.createFixCorner();
	},
	init: function(id, pivotIndex, $tr, styleString) {
		this.$table = $("#"+id);
		
		// check empty table
		$tr = this.$table.find("tr");
		if ($tr.length < 2) {
			console.log("Empty table");
			return;
		}
		
		// set the freezed header & column offset
		this.offset = $tr.first().offset();
		
		// set the margin of the fixed tables
		this.margin = [parseInt(this.$table.css("margin-top")), parseInt(this.$table.css("margin-left"))];
		
		// add style
		styleString = '#fixHeader{margin:'+this.margin[0]+'px 0 0 '+this.margin[1]+'px;background-color:#fff;position:absolute;z-index:7}';
		styleString += '#fixColumn{margin:'+this.margin[0]+'px 0 0 '+this.margin[1]+'px;background-color:#ccc;position:absolute;z-index:8}';
		styleString += '#fixCorner{margin:'+this.margin[0]+'px 0 0 '+this.margin[1]+'px;position:absolute;z-index:9}';
		$("head").append($('<style></style>').append(styleString));
		
		// create fixed tables
		this.createFixPanels(pivotIndex);
		
		// bind scroll handler
		$(document).scroll(function() {
			if (ColHeadFixer.$fixHeader) {
				ColHeadFixer.$fixHeader.css((
					($(this).scrollTop() > ColHeadFixer.offset.top)? {marginTop: 0, top: $(this).scrollTop()+"px"}: {marginTop: ColHeadFixer.margin[0], top: "auto"}
				));
			}
		}).scroll();
		
		// bind resize handler
		$(window).resize(function() {
			clearTimeout(ColHeadFixer.timer);
			
			if (ColHeadFixer.$fixCorner) {
				ColHeadFixer.timer = setTimeout(function() {
					ColHeadFixer.createFixPanels();
				}, 100);
			}
		});
	},
	freezableHandler: function() {
		if ($(this).prop("checked")) {
			if (ColHeadFixer.$table) {
				ColHeadFixer.createFixPanels();
			} else {
				ColHeadFixer.init($(this).attr("name"), parseInt($(this).attr("alt")) || 1);
			}
		} else {
			ColHeadFixer.removeFixPanels();
		}
	}
}