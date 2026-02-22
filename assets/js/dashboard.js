$(function () {
    function saveState() {
        dataItem = [];
        grid[0].engine.nodes.forEach(function (node) {
            dataItem.push({id: node.id, x: node.x, y: node.y, width: node.w, height: node.h, position: "manual"});
        });

        grid[1].engine.nodes.forEach(function (node) {
            dataItem.push({
                id: node.id, x: node.x, y: node.y, width: node.w, height: node.h, position: "manual", hidden: true
            });
        });

        var jsonpos = JSON.stringify(dataItem);

        $.request("onDashboardLayoutUpdate", {
            data: { dashboardlayout: jsonpos },
        });
    }

    var grid = GridStack.initAll();

    var hideGridItemFunction = (function (e) {
        grid[0].removeWidget(e.target);
        grid[1].addWidget(e.target);
        saveState();
    });

    var showGridItemFunction = (function (e) {
        var componentId = $(e.target).data('component');
        el = document.querySelector('#' + componentId);
        grid[1].removeWidget(el);
        grid[0].addWidget(el);
        saveState();
    });

    $(".grid-stack-item").on("hideGridItem", hideGridItemFunction);
    $(".add-component-link").on("showGridItem", showGridItemFunction);

    $(window).on('ajaxUpdateComplete', function() {
        // Clear listeners on previous items and attach new for all of them once again
        $(".grid-stack-item").unbind("hideGridItem");
        $(".grid-stack-item").on("hideGridItem", hideGridItemFunction);

        $(".add-component-link").unbind("showGridItem");
        $(".add-component-link").on("showGridItem", showGridItemFunction);
    });

    $(".grid-stack").on('change', function() {
        saveState();
    });
});
