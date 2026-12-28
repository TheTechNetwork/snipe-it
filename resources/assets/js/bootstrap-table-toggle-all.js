/**
 * Repairs the "Toggle all" entry of the column menu for Bootstrap 3.
 *
 * bootstrap-table 1.27+ writes the toggle-all class as a bare attribute and
 * leaves out the <li> when Bootstrap 3 is in use. Its own click handler then
 * treats "Toggle all" as a column, so nothing is toggled. Remove this file
 * when bootstrap-table renders
 * <li class="dropdown-item-marker"><label><input class="toggle-all"> again.
 */
(function ($) {
    'use strict';

    var utils = $.fn.bootstrapTable.utils;
    var getCheckboxHtml = utils.getCheckboxHtml;

    utils.getCheckboxHtml = function (options) {
        var html = getCheckboxHtml.call(utils, options);

        if (options.extraClass !== 'toggle-all' || html.indexOf(' toggle-all>') === -1) {
            return html;
        }

        return '<li class="dropdown-item-marker" role="menuitem">'
            + html.replace(' toggle-all>', ' class="toggle-all">')
            + '</li>';
    };
})(window.jQuery);
