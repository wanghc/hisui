/**
 * 基于tree实现menutree 
 */
(function ($) {
    $.parser.plugins.push('menutree');

    function create(ele){

        if($.hisui.getHisuiStyle()=='pure' || $.hisui.getHisuiStyle()=='vben'){
            var p=$('<div class="menutree-wrap"><div class="menutree-searchbox-wrap"><div class="menutree-searchbox-proxy"></div></div><div class="menutree-tree-wrap"></div><div class="menutree-collapse-wrap"></div></div>').insertAfter(ele);
        }else{
            var p=$('<div class="menutree-wrap"><div class="menutree-collapse-wrap"></div><div class="menutree-searchbox-wrap"></div><div class="menutree-tree-wrap"></div></div>').insertAfter(ele);
        }

        p.panel({ doSize: false,border:false ,onResize:function(w,h){
            setTimeout(function(){
                resizeItem(ele,{width:w,height:h})
            },0)
            
        }});
        p.panel("panel").addClass("menutree").bind("_resize", function (e, arg) {
            var opts = $.data(ele, "menutree").options;
            if (opts.fit == true || arg) {
                resize(ele);
            }
            return false;
        });

        var sp = $('<div class="menutree-wrap"><div class="menutree-tree-wrap"></div></div>').appendTo('body');
        sp.panel({
            doSize: false, closed: true, border:false ,cls: "menutree menutree-sp", style: { position: "absolute", zIndex: 10 }, onOpen: function () {
                var p = $(this).panel("panel");
                if ($.fn.menu) {
                    p.css("z-index", $.fn.menu.defaults.zIndex++);
                } else {
                    if ($.fn.window) {
                        p.css("z-index", $.fn.window.defaults.zIndex++);
                    }
                }
                $(this).panel("resize");
            }, onBeforeClose: function () {

            }, onClose: function () {
                var state = $.data(ele, "menutree");
                if(state && state._isClickShowSub) {
                    state._isClickShowSub=false;
                }

                if(state.panel) {
                    state.panel.find('.menutree-root-hover').removeClass('menutree-root-hover');
                }

            }
        });

        $(document).off(".menutree").on("mousedown.menutree", function (e) {
            var p = $(e.target).closest("div.menutree-sp");
            if (p.length) {
                return;
            }
            if($('.menutree-sp:visible').length>0) {
                $('.menutree-sp>.menutree-wrap:visible').panel('close');
            }
        })

        $(ele).addClass('menutree-f').hide();


        return {panel:p,subpanel:sp};
    };

    /* menutree-tree-wrap 自定义滚动条：useCustomScrollbar=true 且 Chrome 内核时启用 */
    var activeTreeScrollbar = null;
    var treeScrollbarDocumentReady = false;
    var treeScrollbarMask = null;
    var nodeOverflowResizeReady = false;
    var treeScrollbarSize = 16;
    var treeScrollbarBtnSizeV = 12;
    var treeScrollbarBtnSizeH = 16;
    var treeScrollbarStep = 40;

    function isChromeKernel() {
        var ua = navigator.userAgent || '';
        return ua.indexOf('Chrome/') > -1;
    }

    function stopTreeScrollbarDrag() {
        if (activeTreeScrollbar) {
            activeTreeScrollbar.dragging = false;
            activeTreeScrollbar.thumbV.css({ left: '', width: '', borderRadius: '' });
            activeTreeScrollbar.thumbH.css({ top: '', height: '', borderRadius: '' });
        }
        activeTreeScrollbar = null;
        if (treeScrollbarMask) treeScrollbarMask.hide();
    }

    function bindTreeScrollbarDocumentEvents() {
        if (treeScrollbarDocumentReady) return;
        treeScrollbarDocumentReady = true;
        treeScrollbarMask = $('<div class="menutree-scrollbar-mask"></div>').appendTo('body').hide();
        $(document).on('mousemove.menutreeScrollbar', function (e) {
            var state = activeTreeScrollbar;
            if (!state || !state.dragging) return;
            var el = state.el;
            if (state.dragAxis == 'h') {
                var maxLeft = state.maxLeft;
                if (maxLeft <= 0) return;
                var left = state.startLeft - treeScrollbarBtnSizeH + (e.pageX - state.startX);
                if (left < 0) left = 0;
                if (left > maxLeft) left = maxLeft;
                el.scrollLeft = left / maxLeft * (el.scrollWidth - el.clientWidth);
            } else {
                var maxTop = state.maxTop;
                if (maxTop <= 0) return;
                var top = state.startTop - treeScrollbarBtnSizeV + (e.pageY - state.startY);
                if (top < 0) top = 0;
                if (top > maxTop) top = maxTop;
                el.scrollTop = top / maxTop * (el.scrollHeight - el.clientHeight);
            }
        }).on('mouseup.menutreeScrollbar', stopTreeScrollbarDrag);
        $(window).on('blur.menutreeScrollbar', stopTreeScrollbarDrag);
    }

    function getTreeScrollElement(wrap) {
        var state = $(wrap).data('menutree-scrollbar');
        return state && state.scroller ? state.scroller : $(wrap);
    }

    function initTreeScrollbar(wrap, opts, scrollEl, hostEl) {
        if (!opts || opts.useCustomScrollbar !== true) return;
        if (!isChromeKernel()) return;
        wrap = $(wrap);
        if (wrap.length == 0) return;

        var target = scrollEl ? $(scrollEl) : wrap;
        if (target.length == 0 || target.data('menutree-scrollbar')) return;
        bindTreeScrollbarDocumentEvents();

        var host;
        var el;
        if (scrollEl) {
            el = target[0];
            host = $(hostEl || target.parent());
            host.addClass('menutree-accordion-scroll-host');
            target.addClass('menutree-custom-scrollbar');
        } else {
            var children = wrap.children();
            var inner = $('<div class="menutree-tree-scroll"></div>');
            inner.append(children);
            if (wrap.closest('.menutree-sp').length > 0) inner.css('height', 'auto');
            wrap.addClass('menutree-custom-scrollbar').append(inner);
            el = inner[0];
            host = wrap;
            target = inner;
        }
        var scroller = $(el);

        var barV = $('<div class="menutree-scrollbar"><span class="menutree-scrollbar-btn-up"></span><span class="menutree-scrollbar-btn-down"></span><div class="menutree-scrollbar-thumb"></div></div>').appendTo(host);
        var barH = $('<div class="menutree-scrollbar-h"><span class="menutree-scrollbar-btn-left"></span><span class="menutree-scrollbar-btn-right"></span><div class="menutree-scrollbar-thumb-h"></div></div>').appendTo(host);
        var thumbV = barV.find('.menutree-scrollbar-thumb');
        var thumbH = barH.find('.menutree-scrollbar-thumb-h');
        var state = {
            el: el, wrap: wrap, scroller: scroller, host: host, barV: barV, barH: barH, thumbV: thumbV, thumbH: thumbH,
            dragging: false, dragAxis: 'v', startX: 0, startY: 0, startLeft: 0, startTop: 0,
            trackW: 0, trackH: 0, maxTop: 0, maxLeft: 0
        };

        function update() {
            var viewW = el.clientWidth;
            var viewH = el.clientHeight;
            var contentW = el.scrollWidth;
            var contentH = el.scrollHeight;
            if (viewW <= 0 || viewH <= 0) {
                barV.hide();
                barH.hide();
                return;
            }

            var hasV = contentH > viewH + 1;
            var hasH = contentW > viewW + 1;
            var trackH = viewH - (hasH ? treeScrollbarSize : 0);
            var trackW = viewW - (hasV ? treeScrollbarSize : 0);
            if (trackH < 0) trackH = 0;
            if (trackW < 0) trackW = 0;
            state.trackH = trackH;
            state.trackW = trackW;

            var thumbAreaH = trackH - treeScrollbarBtnSizeV * 2;
            if (thumbAreaH < 0) thumbAreaH = 0;
            var thumbAreaW = trackW - treeScrollbarBtnSizeH * 2;
            if (thumbAreaW < 0) thumbAreaW = 0;

            if (hasV && thumbAreaH > 0) {
                barV.show().css('height', trackH + 'px');
                var thumbVHeight = Math.floor(thumbAreaH * viewH / contentH);
                if (thumbVHeight < 24) thumbVHeight = 24;
                if (thumbVHeight > thumbAreaH) thumbVHeight = thumbAreaH;
                var maxTop = thumbAreaH - thumbVHeight;
                var thumbVTop = treeScrollbarBtnSizeV + Math.floor(el.scrollTop / (contentH - viewH) * maxTop);
                if (isNaN(thumbVTop) || thumbVTop < treeScrollbarBtnSizeV) thumbVTop = treeScrollbarBtnSizeV;
                if (thumbVTop > treeScrollbarBtnSizeV + maxTop) thumbVTop = treeScrollbarBtnSizeV + maxTop;
                state.maxTop = maxTop;
                thumbV.css({ top: thumbVTop + 'px', height: thumbVHeight + 'px' });
            } else {
                barV.hide();
                state.maxTop = 0;
            }

            if (hasH && thumbAreaW > 0) {
                barH.show().css('width', trackW + 'px');
                var thumbHWidth = Math.floor(thumbAreaW * viewW / contentW);
                if (thumbHWidth < 24) thumbHWidth = 24;
                if (thumbHWidth > thumbAreaW) thumbHWidth = thumbAreaW;
                var maxLeft = thumbAreaW - thumbHWidth;
                var thumbHLeft = treeScrollbarBtnSizeH + Math.floor(el.scrollLeft / (contentW - viewW) * maxLeft);
                if (isNaN(thumbHLeft) || thumbHLeft < treeScrollbarBtnSizeH) thumbHLeft = treeScrollbarBtnSizeH;
                if (thumbHLeft > treeScrollbarBtnSizeH + maxLeft) thumbHLeft = treeScrollbarBtnSizeH + maxLeft;
                state.maxLeft = maxLeft;
                thumbH.css({ left: thumbHLeft + 'px', width: thumbHWidth + 'px' });
            } else {
                barH.hide();
                state.maxLeft = 0;
            }

            if (host !== wrap) {
                var ulPos = scroller.position();
                barV.css('top', ulPos.top + 'px');
                barH.css('left', ulPos.left + 'px');
            }
        }

        state.update = update;
        target.data('menutree-scrollbar', state);
        if (!scrollEl) wrap.data('menutree-scrollbar', state);
        scroller.on('scroll.menutreeScrollbar', update);
        $(window).on('resize.menutreeScrollbar', update);
        if (!wrap.data('menutree-scrollbar-click')) {
            wrap.data('menutree-scrollbar-click', true);
            var clickTimer = null;
            wrap.find('.menutree-tree').on('click.menutreeScrollbar', function () {
                // tree 的展开/折叠动画为 slideDown/slideUp("normal")，约 400ms，动画过程中持续同步滑块
                if (clickTimer) clearInterval(clickTimer);
                var tick = 0;
                updateTreeScrollbars(wrap);
                clickTimer = setInterval(function () {
                    updateTreeScrollbars(wrap);
                    tick++;
                    if (tick >= 10) {
                        clearInterval(clickTimer);
                        clickTimer = null;
                        updateTreeScrollbars(wrap);
                    }
                }, 50);
            });
        }
        thumbV.on('mousedown.menutreeScrollbar', function (e) {
            e.preventDefault();
            e.stopPropagation();
            state.dragging = true;
            state.dragAxis = 'v';
            state.startY = e.pageY;
            state.startTop = parseInt(thumbV.css('top'), 10) || 0;
            thumbV.css({ left: 0, width: treeScrollbarSize + 'px', borderRadius: (treeScrollbarSize / 2) + 'px' });
            activeTreeScrollbar = state;
            treeScrollbarMask.show();
        }).on('wheel.menutreeScrollbar', function (e) {
            var oe = e.originalEvent || {};
            var delta = oe.deltaY || 0;
            if (delta == 0) return;
            e.preventDefault();
            e.stopPropagation();
            el.scrollTop += delta;
        });
        thumbH.on('mousedown.menutreeScrollbar', function (e) {
            e.preventDefault();
            e.stopPropagation();
            state.dragging = true;
            state.dragAxis = 'h';
            state.startX = e.pageX;
            state.startLeft = parseInt(thumbH.css('left'), 10) || 0;
            thumbH.css({ top: 0, height: treeScrollbarSize + 'px', borderRadius: (treeScrollbarSize / 2) + 'px' });
            activeTreeScrollbar = state;
            treeScrollbarMask.show();
        }).on('wheel.menutreeScrollbar', function (e) {
            var oe = e.originalEvent || {};
            var delta = oe.deltaX || oe.deltaY || 0;
            if (delta == 0) return;
            e.preventDefault();
            e.stopPropagation();
            el.scrollLeft += delta;
        });
        barV.find('.menutree-scrollbar-btn-up').on('mousedown.menutreeScrollbar', function (e) {
            e.preventDefault();
            e.stopPropagation();
            el.scrollTop -= treeScrollbarStep;
        });
        barV.find('.menutree-scrollbar-btn-down').on('mousedown.menutreeScrollbar', function (e) {
            e.preventDefault();
            e.stopPropagation();
            el.scrollTop += treeScrollbarStep;
        });
        barH.find('.menutree-scrollbar-btn-left').on('mousedown.menutreeScrollbar', function (e) {
            e.preventDefault();
            e.stopPropagation();
            el.scrollLeft -= treeScrollbarStep;
        });
        barH.find('.menutree-scrollbar-btn-right').on('mousedown.menutreeScrollbar', function (e) {
            e.preventDefault();
            e.stopPropagation();
            el.scrollLeft += treeScrollbarStep;
        });
        barV.on('mousedown.menutreeScrollbar', function (e) {
            if (e.target !== barV[0]) return;
            e.preventDefault();
            e.stopPropagation();
            var y = e.pageY - barV.offset().top;
            var thumbTop = parseInt(thumbV.css('top'), 10) || 0;
            var thumbH = thumbV.outerHeight();
            if (y < thumbTop) el.scrollTop -= el.clientHeight;
            else if (y > thumbTop + thumbH) el.scrollTop += el.clientHeight;
        }).on('wheel.menutreeScrollbar', function (e) {
            var oe = e.originalEvent || {};
            var delta = oe.deltaY || 0;
            if (delta == 0) return;
            e.preventDefault();
            el.scrollTop += delta;
        });
        barH.on('mousedown.menutreeScrollbar', function (e) {
            if (e.target !== barH[0]) return;
            e.preventDefault();
            e.stopPropagation();
            var x = e.pageX - barH.offset().left;
            var thumbLeft = parseInt(thumbH.css('left'), 10) || 0;
            var thumbW = thumbH.outerWidth();
            if (x < thumbLeft) el.scrollLeft -= el.clientWidth;
            else if (x > thumbLeft + thumbW) el.scrollLeft += el.clientWidth;
        }).on('wheel.menutreeScrollbar', function (e) {
            var oe = e.originalEvent || {};
            var delta = oe.deltaX || oe.deltaY || 0;
            if (delta == 0) return;
            e.preventDefault();
            el.scrollLeft += delta;
        });
        update();
    }

    function updateTreeScrollbar(wrap) {
        var state = $(wrap).data('menutree-scrollbar');
        if (state) state.update();
    }

    function updateTreeScrollbars(wrap) {
        updateTreeScrollbar(wrap);
        $(wrap).find('.menutree-li-level1>ul').each(function () {
            updateTreeScrollbar(this);
        });
        syncNodeTextWidth($(wrap).find('.menutree-tree').first());
    }

    function syncNodeTextWidth(tree) {
        tree = $(tree);
        var opts = tree.data('menutree-node-overflow-opts');
        if (!opts || (opts.nodeTextOverflow != 'ellipsis' && opts.nodeTextOverflow != 'wrap')) return;
        tree.find('.tree-node').each(function () {
            var node = this;
            var $node = $(node);
            var nodeWidth = node.clientWidth;
            nodeWidth -= parseFloat($node.css('paddingLeft')) || 0;
            nodeWidth -= parseFloat($node.css('paddingRight')) || 0;
            if (nodeWidth <= 0) return;
            var title = null;
            var used = 0;
            var children = node.children;
            for (var i = 0; i < children.length; i++) {
                var child = children[i];
                var $child = $(child);
                if ($child.hasClass('tree-title')) {
                    title = child;
                    continue;
                }
                if ($child.css('position') == 'absolute' || $child.css('display') == 'none') continue;
                used += child.offsetWidth;
                used += parseFloat($child.css('marginLeft')) || 0;
                used += parseFloat($child.css('marginRight')) || 0;
            }
            if (!title) return;
            var $title = $(title);
            var maxWidth = nodeWidth - used;
            maxWidth -= parseFloat($title.css('marginLeft')) || 0;
            maxWidth -= parseFloat($title.css('marginRight')) || 0;
            if (maxWidth < 20) maxWidth = 20;
            $title.css('max-width', maxWidth + 'px');
        });
    }

    function applyNodeTextOverflowClass(wrap, opts, tree) {
        var v = opts.nodeTextOverflow;
        $(wrap).removeClass('menutree-node-ellipsis menutree-node-wrap');
        if (v == 'ellipsis' || v == 'wrap') {
            $(wrap).addClass('menutree-node-' + v);
            if (tree) {
                $(tree).data('menutree-node-overflow-opts', opts);
                syncNodeTextWidth(tree);
            }
            if (!nodeOverflowResizeReady) {
                nodeOverflowResizeReady = true;
                $(window).on('resize.menutreeNodeOverflow', function () {
                    $('.menutree-tree').each(function () {
                        if ($(this).data('menutree-node-overflow-opts')) syncNodeTextWidth(this);
                    });
                });
            }
        }
    }

    function applyNodeTextOverflow(tree, opts) {
        if (opts.nodeTextOverflow != 'ellipsis' || !$.fn.tooltip) return;
        tree.off('.menutreeTextOverflow').on('mouseenter.menutreeTextOverflow', '.tree-node', function () {
            // 只有节点或标题真实溢出时才触发 tooltip，宽度变化后每次移入都重新判断
            var $node = $(this);
            var $title = $node.find('.tree-title').first();
            if ($title.length == 0) return;
            if (this.scrollWidth <= this.clientWidth && $title[0].scrollWidth <= $title[0].clientWidth) return;
            if (!$.data(this, 'tooltip')) {
                $node.tooltip({
                    showEvent: 'tooltipshow',
                    hideEvent: 'mouseleave',
                    zIndex: 9900000,
                    content: function () {
                        var clone = $(this).find('.tree-title').first().clone();
                        clone.find('.menutree-tip-count').remove();
                        return clone.text();
                    }
                });
            }
            $node.trigger('tooltipshow');
        });
    }

    function resize(ele, size) {
        var opts = $.data(ele, "menutree").options;
        var panel = $.data(ele, "menutree").panel;
        if (size) {
            if (size.width) {
                opts.width = size.width;
            }
            if (size.height) {
                opts.height = size.height;
            }
        }
        if (opts.fit == true) {
            var p = panel.panel("panel").parent();
            if(!opts.collapsed) {  //收缩状态不进行宽度计算
                opts.width = p.width();
            }
            opts.height = p.height();
        }
        if (opts.collapsed) {
            panel.panel("resize", { height: opts.height });  //收缩状态不重新resize宽度
        }else{
            panel.panel("resize", { width: opts.width, height: opts.height });
        }
        
        
    };
    function resizeItem(ele){
        var state = $.data(ele, "menutree");
        var opts = state.options;
        var panel = state.panel;
        var cw=panel.find('.menutree-collapse-wrap');
        var sw=panel.find('.menutree-searchbox-wrap');
        var tw=panel.find('.menutree-tree-wrap');
        var s=sw.find('.menutree-searchbox');
        if(s.length>0) s.searchbox('resize',opts.width);
        var treeHeight=opts.height-(tw.offset().top-tw.parent().offset().top);

        if(($.hisui.getHisuiStyle()=='pure' || $.hisui.getHisuiStyle()=='vben' )&& opts.collapsible){
            treeHeight=treeHeight-cw.outerHeight();
        }
        tw._outerHeight(treeHeight);
        if (opts.accordion && state.tree) {
            state._accordionPending = false;
            setTreeAccordion(state.tree, opts);
        } else {
            updateTreeScrollbars(tw);
        }
    }
    function setCollapse(ele){
        var state=$.data(ele, "menutree");
        var opts = state.options;
        var panel = state.panel;
        var cw=panel.find('.menutree-collapse-wrap');
        var c=cw.find('.menutree-collapse');
        if(c.length==0) {
            c=$('<span class="menutree-collapse menutree-expanded"></span>').appendTo(cw);
            state.collapse=c;
            c.on('click',function(){
                if($(this).hasClass('menutree-expanded')) { //当前为展开状态
                    $(this).removeClass('menutree-expanded');

                    panel.panel('panel').addClass('menutree-min');
                    panel.panel('resize',{width:opts.minwidth});

                    $(this).addClass('menutree-collapsed');
                    opts.collapsed=true;
                    opts.onPanelCollapse.call(ele,opts.minwidth) //向左折叠

                }else if($(this).hasClass('menutree-collapsed')){ //当前为折叠状态
                    $(this).removeClass('menutree-collapsed');
                    panel.panel('panel').removeClass('menutree-min');
                    panel.panel('resize',{width:opts.width});
                    $(this).addClass('menutree-expanded');
                    opts.collapsed=false;
                    opts.onPanelExpand.call(ele,opts.width) //向右展开
                }



            })
        }

        var styleCode=$.hisui.getHisuiStyle();
        if (styleCode=='pure' || styleCode=='lite' || styleCode=='lightblue' || styleCode=='vben') { //纯净版title在折叠处  极简 浅蓝也在折叠处
            if(opts.title) {
                var tt=cw.find('.menutree-tree-title');
                cw.addClass('menutree-collapse-wrap-withtitle');
                if(tt.length==0) {
                    tt=$('<div class="menutree-tree-title"></div>').prependTo(cw);
                }
                tt.html( $.hisui.getTrans(opts.title) );
            }else{
                cw.find('.menutree-tree-title').remove();
                cw.removeClass('menutree-collapse-wrap-withtitle');
            }
        }

       
        if(opts.collapsible){
            cw.removeClass('menutree-hidden');
        }else{
            cw.addClass('menutree-hidden');
        }
    }

    //展开
    function expandMenuTree(ele){
        var state=$.data(ele, "menutree");
        var c=state.collapse;
        if(c.hasClass('menutree-collapsed')){
            c.trigger('click');
        }
    }


    function setSearchbox(ele){
        var state=$.data(ele, "menutree")
        var opts = state.options;
        var panel = state.panel;
        var sw=panel.find('.menutree-searchbox-wrap');
        var s=sw.find('.menutree-searchbox');
        if(s.length==0) {
            s=$('<input class="menutree-searchbox" />').appendTo(sw);
            state.searchbox=s;
        }
        s.searchbox({
            searcher:function (q){
                var t=panel.find('.menutree-tree');
                if (t.length>0) {
                    var data=t.tree('getRoots');
                    formatData(data,q,null,opts.searchFields);
                    var keepRoot=!opts.rootCollapsible;  //如果root菜单可折叠 则不keeproot
                    formatNode(data,q,true,keepRoot );

                    var qChanged=(state._q!=q);
                    state._q=q;

                    if(q && opts.expandAllOnSearch && !opts.accordion){ //搜索时展开所有   手风琴模式不能展开所有
                        t.tree('expandAll');
                    }else if(!q && opts.collapseAllOnNoSearch){
                        t.tree('collapseAll');
                    }
                    updateTreeScrollbars(panel.find('.menutree-tree-wrap'));
                }

            },
            prompt:opts.prompt,
            height:$.hisui.getHisuiStyle()=='vben'?32:$.fn.searchbox.defaults.height
        })
        s.next('.searchbox').addClass('menutree-searchbox-searchbox');

        if(opts.searchable){
            sw.removeClass('menutree-hidden');
        }else{
            sw.addClass('menutree-hidden');
        }

        sw.find('.menutree-searchbox-proxy').off('click.menutree').on('click.menutree',function(e){
            expandMenuTree(ele);
            setTimeout(function(){
                s.searchbox('textbox').focus();
            },200);
        });
    }

    function addTreeLiCls(jq,level){
        level=level||1;
        if(jq && jq.length>0 ) {
            jq.find('>li').each(function(){
                var clsName='menutree-li-level'+(level>2?'x':level)
                if (!$(this).hasClass(clsName)) {
                    $(this).removeClass( 'menutree-li-level1 menutree-li-level2 menutree-li-levelx' ).addClass(clsName)
                }

                var nextLevl=$(this).find('>ul');
                if(nextLevl.length>0) {
                    addTreeLiCls(nextLevl,level+1); //下级
                }else{
                    if(level>1) {
                        $(this).find('>.tree-node>.tree-indent').last().addClass('tree-indent-hit');  //最后一个缩进要和折叠按钮同宽度
                    }
                }
                
            })
        }

        if(level==1 && jq.find('li.menutree-li-levelx').length==0) {
            jq.addClass('menutree-tree-nox');
        }else{
            jq.removeClass('menutree-tree-nox');
        }

        
    }

    function setTreeAccordion($tree, opts){
        var rootHeight=0;
        $tree.find('.menutree-li-level1>.tree-node').each(function(){
            rootHeight+=$(this).outerHeight();
        })
        var wrap=$tree.closest('.menutree-tree-wrap');
        var titleHeight=0;
        wrap.find('.menutree-tree-title:visible').each(function(){
            titleHeight+=$(this).outerHeight(true);
        });
        var parentHeight=wrap.height()-titleHeight;
        if(parentHeight<rootHeight) parentHeight=rootHeight;
        
        $tree.find('.menutree-li-level1>ul').each(function(){
            $(this).outerHeight(parentHeight-rootHeight);
        })

        wrap.addClass('menutree-tree-accordion')
        if (opts && opts.accordion && opts.useCustomScrollbar) {
            $tree.find('.menutree-li-level1>ul').each(function(){
                initTreeScrollbar(wrap, opts, this, $(this).parent());
            });
        }
        updateTreeScrollbars(wrap);


    }

    function setTree(ele){
        var state=$.data(ele, "menutree")
        var opts = state.options;
        var panel = state.panel;
        var tw=panel.find('.menutree-tree-wrap');
        var t=tw.find('.menutree-tree');
        
        if(t.length==0) {
            t=$('<div class="menutree-tree" ></div>').appendTo(tw);
            state.tree=t;
        }
        var treeOpts=$.extend({},opts,{
            formatter:treeNodeFormatter,
            onClick: function (node) {
                if (!t.tree('isLeaf',node.target)) {   //菜单组允许点击进行展开折叠
                    var roots=t.tree('getRoots');
                    var isRoot=$.hisui.indexOfArray(roots,'id',node.id)>-1; //是否是根节点
                    if (opts.rootCollapsible||!isRoot) {  //根节点允许折叠 或者不是根节点
                        
                        if(opts.onlyOneExpanded && node.state=='closed') {  //只允许一个打开  需要将同级已打开的关掉
                            var p=t.tree('getParent',node.target),bros=null;
                            if(p) {
                                bros=t.tree('getChildren',p.target);
                            }else{
                                bros=roots;
                            }

                            $.each(bros,function(i,o){
                                if(o.id!=node.id && o.state=='open') t.tree('collapse',o.target);
                            })
                        }else if(opts.accordion && isRoot && node.state=='closed'){
                            var bros=roots;
                            $.each(bros,function(i,o){
                                if(o.id!=node.id && o.state=='open') t.tree('collapse',o.target);
                            })
                        }
                        t.tree('toggle',node.target);

                    }
                    opts.onMenuGroupClick.call(ele,node);
                }else{
                    opts.onMenuClick.call(ele,node);

                }
                opts.onClick.call(this,node)
            },onBeforeExpand:function(node){  //菜单展开前 关闭其它 
                if(opts.onBeforeExpand){ //onBeforeExpand事件
                    var flag=opts.onBeforeExpand.call(ele,node);
                    if(flag===false) return false;
                }
                var roots=t.tree('getRoots');
                if(opts.onlyOneExpanded) {  //只允许一个打开  需要将同级已打开的关掉
                    var p=t.tree('getParent',node.target),bros=null;
                    if(p) {
                        bros=t.tree('getChildren',p.target);
                    }else{
                        bros=roots;
                    }

                    $.each(bros,function(i,o){
                        if(o.id!=node.id && o.state=='open' && !(opts.expandAllOnSearch && state._q)) {  // 搜索展开所有且在搜索 不关闭
                            t.tree('collapse',o.target);
                        }
                    })
                }else if(opts.accordion){
                    var p=t.tree('getParent',node.target),bros=null;
                    if(!p){
                        bros=t.tree('getRoots');
                        $.each(bros,function(i,o){
                            if(o.id!=node.id && o.state=='open' && !(opts.expandAllOnSearch && state._q)) {  // 搜索展开所有且在搜索 不关闭
                                t.tree('collapse',o.target);
                            }
                        })
                    }
                }

            },onBeforeCollapse:function(node){
                if(opts.onBeforeCollapse){ //onBeforeCollapse事件
                    var flag=opts.onBeforeCollapse.call(ele,node);
                    if(flag===false) return false;
                }
                if(!opts.rootCollapsible) { //根节点不允许折叠
                    var p=t.tree('getParent',node.target);
                    if(!p) return false;
                }

            },onExpand:function(node){
                if(opts.onExpand) opts.onExpand.call(t[0],node);
                updateTreeScrollbars(tw); //动画结束后精确同步
            },onCollapse:function(node){
                if(opts.onCollapse) opts.onCollapse.call(t[0],node);
                updateTreeScrollbars(tw); //动画结束后精确同步
            },onLoadSuccess:function(node,data){
                opts.onLoadSuccess.call(ele,node,data);
                addTreeLiCls(t)  //为树各级节点的li元素增加样式类
                updateTreeScrollbars(tw);
                //setTreeDataState(data,!node,opts.onlyOneExpanded,opts.rootCollapsible);
                if(opts.accordion){
                    state._accordionPending = true;
                    if (tw.outerHeight() > 0) {
                        state._accordionPending = false;
                        setTreeAccordion(t, opts);
                    }
                }
            },loadFilter:function(data,par){
                var tdata=opts.loadFilter.call(ele,data,par);
                setTreeDataState(tdata,!par,opts.onlyOneExpanded,opts.rootCollapsible,opts.accordion);
                return tdata;
            },
            onSelect:function(node){
                if (t.tree('isLeaf',node.target)) {
                    t.find('.menutree-child-selected').removeClass('menutree-child-selected');

                    var tempNode=$(node.target).parent().parent().prev('.tree-node');
                    while(tempNode.length>0) {
                        tempNode.addClass('menutree-child-selected');
                        tempNode=tempNode.parent().parent().prev('.tree-node');
                    }
                }
                opts.onSelect.call(t[0],node);
            }
        })
        t.tree(treeOpts);
        applyNodeTextOverflowClass(tw, opts, t);
        applyNodeTextOverflow(t, opts);


        if(opts.title) {
            var tt=tw.find('.menutree-tree-title');
            if(tt.length==0) {
                tt=$('<div class="menutree-tree-title"></div>').prependTo(tw);
            }
            tt.html( $.hisui.getTrans(opts.title) );
            tw.addClass('menutree-tree-withtitle');
        }else{
            tw.find('.menutree-tree-title').remove();
            tw.removeClass('menutree-tree-withtitle');
        }

        if (!opts.rootCollapsible) {  //如果禁止根节点折叠
            tw.addClass('menutree-tree-norootcollapse');
        }else{
            tw.removeClass('menutree-tree-norootcollapse');
        }

        if(opts.collapsible) {  //允许向左折叠
            tw.addClass('menutree-tree-collapsible');

            setSubTree(ele);
        }else{
            tw.removeClass('menutree-tree-collapsible');
        }

        t.off('.menutree').on('mouseenter.menutree', '>li', function () {
            var $that=$(this);
            if ($that.closest('.menutree').hasClass('menutree-min') && !state._isClickShowSub ) {
                if(state._hideSubTimer) clearTimeout(state._hideTimer);
                state._showSubTimer=setTimeout(function(){
                    showSubTree($that);
                },200)
            }
        }).on('mouseleave.menutree','>li',function(){
            var $that=$(this);
            if ($that.closest('.menutree').hasClass('menutree-min') && !state._isClickShowSub) {
                if(state._showSubTimer) clearTimeout(state._showSubTimer);
                state._hideSubTimer=setTimeout(function(){
                    var sp = state.subpanel;
                    sp.panel('close');
                    state._isClickShowSub=false;
                })
            }
        }).on('click.menutree','>li',function(){
            var $that=$(this);
            if ($that.closest('.menutree').hasClass('menutree-min') ) {
                if(state._hideSubTimer) clearTimeout(state._hideTimer);
                if(state._showSubTimer) clearTimeout(state._showSubTimer);
                showSubTree($that);
                state._isClickShowSub=true;
            }

        })

        function showSubTree($li){
            var sp = state.subpanel;
            var liOffset = $li.offset();
            var x = liOffset.left + $li._outerWidth(),
                y = liOffset.top-1;
            sp.panel("move", { left: x, top: y });
            sp.panel("open");
            var subtree = sp.find('.menutree-tree');

            var target = $li.find('>.tree-node');
            var node = t.tree('getNode', target);
            var cloneNodeData = getCloneNodeData(node);
            if(cloneNodeData.children && cloneNodeData.state!='open') {
                cloneNodeData.state='open';
            }
            var subData = [cloneNodeData];

            ///加载主树节点某一节点所有数据
            subtree.tree('loadData', subData);
            applyNodeTextOverflow(subtree, opts);
            syncNodeTextWidth(subtree);

            ///同步主树的选中状态
            var maintree=state.tree;
            var selected=maintree.tree('getSelected');
            if(selected ) {
                var mynode=subtree.tree('find',selected.id);
                if(mynode) subtree.tree('select',mynode.target);
            }
            ///同步主树的查询状态
            var q=state._q;
            if(q){
                var data=subtree.tree('getRoots');
                formatData(data,q,null,opts.searchFields);
                var keepRoot=!opts.rootCollapsible;  //如果root菜单可折叠 则不keeproot
                formatNode(data,q,true,keepRoot );
                updateTreeScrollbar(sp.find('.menutree-tree-wrap'));
            }


            var partreewrap=$li.closest('.menutree-tree-wrap');
            var partreewrapOffsetTop=partreewrap.offset().top;
            var partreewrapHeight=partreewrap.outerHeight();
            var bottomMaxHeight=partreewrapHeight-(liOffset.top-partreewrapOffsetTop)-1;  //底部剩下空间
            
            var canAutoMoveHeight=Math.floor(partreewrapHeight*0.4); //当底部剩余高度不足0.4时，允许自动移动子树到最佳位置
            if (bottomMaxHeight<canAutoMoveHeight){
                var sbumenuMaxHeight=canAutoMoveHeight; 
            }else{
                sbumenuMaxHeight=bottomMaxHeight; 
            }

            var subtreeWarp=sp.find('.menutree-tree-wrap');
            getTreeScrollElement(subtreeWarp).css({
                'maxHeight':sbumenuMaxHeight+'px',
                'overflowY':'auto',
                'overflowX':'hidden'
            })


            sp.panel("resize", { width: opts.width, height: 'auto' });
            updateTreeScrollbar(subtreeWarp);
            setTimeout(function () {
                updateTreeScrollbar(subtreeWarp);
            }, 0);

            autoMoveSubTreeToBestPosition(ele); //自动将子树移动到最佳位置

            $li.addClass('menutree-root-hover');
        }
        if (!opts.accordion) initTreeScrollbar(tw, opts);
    }




    function setTreeDataState(data,isRoot,onlyOneExpanded,rootCollapsible,accordion){
        var flag=false;
        for (var i=0;i<data.length;i++) {
            var item=data[i];
            if(item.children) {
                if(isRoot) {
                    if(rootCollapsible) { //根节点可折叠情况下 
                        if(item.state!='closed'){
                            if(flag) {
                                if(onlyOneExpanded || accordion) item.state='closed';  //只能一个展开
                            }else{
                                flag=true;
                            }
                        }
                    }else{  //不可折叠情况下 根节点要全展开
                        item.state='open';
                    }
                    if(!item.iconCls) item.iconCls='icon-book-rep';  //为根节点增加图标
                }else{  //
                    if(item.state!='closed'){
                        if(flag) {
                            if(onlyOneExpanded) item.state='closed';  //只能一个展开
                        }else{
                            flag=true;
                        }
                    }
                }
                
                setTreeDataState(item.children,false,onlyOneExpanded,rootCollapsible);
            }

        }
        return data;
    }
    

    function getCloneNodeData(node){
        var ret={};
        for (var i in node) {
            if(i=='domId' || i=='target' ) {
                continue;
            } else if (i=='children') {
                ret.children=[];
                for (var j=0;j<node.children.length;j++) {
                    var newItem=getCloneNodeData(node.children[j]);
                    ret.children.push(newItem);
                }
            }else if (typeof node[i]=='object' ){
                ret[i]=$.extend({},node[i],true);
            }else if (typeof node[i]=='string' || typeof node[i]=='number'){
                ret[i]=node[i];
            }
        }
        return ret;
    }


    function setSubTree(ele){
        var state=$.data(ele, "menutree")
        var opts = state.options;
        var subpanel = state.subpanel;
        var tw=subpanel.find('.menutree-tree-wrap');
        var t=tw.find('.menutree-tree');
        
        if(t.length==0) {
            t=$('<div class="menutree-tree menutree-subtree" ></div>').appendTo(tw);
            state.subtree=t;
        }
        var treeOpts=$.extend({},opts,{
            formatter:treeNodeFormatter,
            onClick: function (node) {
                if (!t.tree('isLeaf',node.target)) {   //菜单组允许点击进行展开折叠
                    var roots=t.tree('getRoots');
                    var isRoot=$.hisui.indexOfArray(roots,'id',node.id)>-1; //是否是根节点
                    if (!isRoot) {  //subtree 根节点不能折叠
                        
                        if(opts.onlyOneExpanded && node.state=='closed') {  //只允许一个打开  需要将同级已打开的关掉
                            var p=t.tree('getParent',node.target),bros=null;
                            if(p) {
                                bros=t.tree('getChildren',p.target);
                            }else{
                                bros=roots;
                            }

                            $.each(bros,function(i,o){
                                if(o.id!=node.id && o.state=='open') t.tree('collapse',o.target);
                            })
                        }
                        t.tree('toggle',node.target);

                    }
                    opts.onMenuGroupClick.call(ele,node);
                }else{
                    subpanel.panel('close');
                    opts.onMenuClick.call(ele,node);

                }
                opts.onClick.call(ele,node)
            },onBeforeExpand:function(node){  //菜单展开前 先关其它
                var roots=t.tree('getRoots');
                var isRoot=$.hisui.indexOfArray(roots,'id',node.id)>-1; //是否是根节点
                if (!isRoot) {  //subtree 根节点不能折叠
                    
                    if(opts.onlyOneExpanded) {  //只允许一个打开  需要将同级已打开的关掉
                        var p=t.tree('getParent',node.target),bros=null;
                        if(p) {
                            bros=t.tree('getChildren',p.target);
                        }else{
                            bros=roots;
                        }

                        $.each(bros,function(i,o){
                            if(o.id!=node.id && o.state=='open') t.tree('collapse',o.target);
                        })
                    }
                }

            },onExpand:function(node){  //subtree操作 同步至原树操作
                var maintree=state.tree;
                var t=maintree.tree('find',node.id);
                maintree.tree('expand',t.target);
                updateTreeScrollbars(tw); //动画结束后精确同步
                debounced_onSubTreeContentHeightChange(ele); //延时处理子树内容高度变化
            },onCollapse:function(node){
                var maintree=state.tree;
                var t=maintree.tree('find',node.id);
                maintree.tree('collapse',t.target);
                updateTreeScrollbars(tw); //动画结束后精确同步
                debounced_onSubTreeContentHeightChange(ele); //延时处理子树内容高度变化
            },onSelect:function(node){
                var maintree=state.tree;
                var mainNode=maintree.tree('find',node.id);
                maintree.tree('select',mainNode.target);

                //给父级增加类menutree-child-selected
                if (t.tree('isLeaf',node.target)) {
                    t.find('.menutree-child-selected').removeClass('menutree-child-selected');

                    var tempNode=$(node.target).parent().parent().prev('.tree-node');
                    while(tempNode.length>0) {
                        tempNode.addClass('menutree-child-selected');
                        tempNode=tempNode.parent().parent().prev('.tree-node');
                    }
                }
                

            },loadFilter:function(data,par){
                var tdata=opts.loadFilter.call(ele,data,par);
                setTreeDataState(tdata,!par,opts.onlyOneExpanded,opts.rootCollapsible);
                return tdata;
            },onLoadSuccess:function(node,data){
                addTreeLiCls(t)
                updateTreeScrollbars(tw);
            }
        })
        t.tree(treeOpts);
        applyNodeTextOverflowClass(tw, opts, t);
        applyNodeTextOverflow(t, opts);
        initTreeScrollbar(tw, opts);


        t.off('.menutree').on('mouseenter.menutree', function () {
            if(state._hideSubTimer) {
                clearTimeout(state._hideSubTimer);
            }
        }).on('mouseleave.menutree',function(){
            if(!state._isClickShowSub) {
                state._hideSubTimer=setTimeout(function(){
                    subpanel.panel('close');
                },200);
            }
        })
    }

    //自动将子树移动到最佳位置
    function autoMoveSubTreeToBestPosition(ele){
        var state=$.data(ele, "menutree")
        var opts = state.options;
        var subpanel = state.subpanel;

        var panel = state.panel;
        var tw=panel.find('.menutree-tree-wrap');

        var mainBottom=tw.offset().top+tw.outerHeight(); //主树底部位置
        var subBottom = subpanel.offset().top + subpanel.outerHeight(); //子树底部位置

        if(subBottom>mainBottom+2) { //子树底部超过主树底部
            
            var subHeight=subpanel.outerHeight();
            var subTop=mainBottom-subHeight; //子树顶部位置
            subpanel.panel('move',{top:subTop}); //移动到主树底部上方
            //console.log('autoMoveSubTreeToBestPosition',subTop);
        }

    }

    function onSubTreeContentHeightChange(ele,subpanel,subtree){
        autoMoveSubTreeToBestPosition(ele);
    
    }
    var debounced_onSubTreeContentHeightChange = $.hisui.debounce(onSubTreeContentHeightChange, 200);


    function treeNodeFormatter(node,search){
        var text=node.text;
        if (search&&search!='') {
            var reg=new RegExp(search, 'ig');
            text=text.replace(reg,"<span class='menutree-reg-word'>"+search+"</span>");
        }

        if(node && node.attributes &&(node.attributes.count && node.attributes.count!='' && node.attributes.count!=0)) {
            return text+' '+'<span class="menutree-tip-count">'+node.attributes.count+'</span>'
        }else{
            return text;
        }
    }

    function isContains(str,q){
        var flag=false;
        if (str.indexOf(q)>-1) {
            flag=true;
        }else{
            var spellArr=$.hisui.getChineseSpellArray(str);
            var len=spellArr.length;

            var spellMatch=false;
            for (var j=0;j<len;j++){
                var spellL=(spellArr[j]||'').toLowerCase();
                var spellIndex=spellL.indexOf(q);
                if(spellIndex>-1) {
                    flag=true;
                    break;
                }

            }

        }
        return flag;
    }

    function formatData(data,search,parent,searchFields){
        var flag=false,
            pok=(parent && parent._ok),
            search=search.toLowerCase();
        for(var i=0;i<data.length;i++){
            var item=data[i];
            item._ok=false;
            if(pok){
                item._ok=true;
            }else{
                var text=item.text.toLowerCase();
                if (isContains(text,search)) {
                    item._ok=true;
                }else if(searchFields){
                    var searchFieldArr=searchFields.split(',');
                    for(var fInd=0;fInd<searchFieldArr.length;fInd++) {
                        var filed=searchFieldArr[fInd];
                        var fieldValue=item[filed];
                        if(!fieldValue && item.attributes) fieldValue=item.attributes[filed];
                        if (fieldValue && isContains(fieldValue,search)) {
                            item._ok=true;
                            break;
                        }
                    }
                }
                
            }
            if (item.children ){
                formatData(item.children,search,item,searchFields);
            }
            if (item._ok) flag=true;
        }
        if (flag && parent) parent._ok=true;
    }
    function formatNode(data,search,isRoot,keepRoot){
        for(var i=0;i<data.length;i++){
            var item=data[i];
            
            if (item.children ){
                formatNode(item.children,search,false,keepRoot);
            }
            var t=$("#"+item.domId);
            
            if (isRoot && keepRoot){
                //保持根节点并且是根节点 不用处理
            }else if (item._ok) {
                var html=treeNodeFormatter(item,search);
                t.find('.tree-title').html(html);
                t.removeClass('menutree-node-hidden');  
            } else{
                t.addClass('menutree-node-hidden');
            }
        }
    }
    function selectById(ele,id){
        var state=$.data(ele, "menutree")
        var node=state.tree.tree('find',id);
        if(node) state.tree.tree('select',node.target);
    }
    function findNode(ele,id){
        var state=$.data(ele, "menutree")
        var node=state.tree.tree('find',id);
        return node;
    }
    $.fn.menutree = function (opt, arg) {
        if (typeof opt == "string") {
            var mth = $.fn.menutree.methods[opt];
            return mth(this, arg);
            
        }
        opt = opt || {};
        return this.each(function () {
            var state = $.data(this, "menutree");
            if (state) {
                $.extend(state.options, opt);
            } else {
                var o=create(this);

                $.data(this, "menutree", {
                    panel:o.panel,
                    subpanel:o.subpanel,
                    options: $.extend({}, $.fn.menutree.defaults, $.fn.menutree.parseOptions(this), opt)
                });
                state = $.data(this, "menutree");
            }

            var hisuiStyle=$.hisui.getHisuiStyle();

            if (state.options.collapsible && !state.options.title) {  //如果是可折叠的
                if(hisuiStyle!='lite' && hisuiStyle!='lightblue' && hisuiStyle!='pure' && hisuiStyle!='vben') {  //炫彩的样式才需要强制默认标题
                    state.options.title=$.fn.menutree.defaults.title;
                }
                
            }

            setCollapse(this);
            setSearchbox(this);
            setTree(this);
            resize(this);
        });
    };

    $.fn.menutree.methods = {
        options: function (jq) {
            return $.data(jq[0], "menutree").options;
        },
        getTree:function(jq){
            return $.data(jq[0], "menutree").tree;
        },selectById:function(jq,param){
            jq.each(function(){
                selectById(this,param)
            })
        },findNode:function(jq,param){
            return findNode(jq[0],param)
        }

    };
    $.fn.menutree.parseOptions = function (ele) {
        var proxy=$('<div class="menutree-default-width"></div>').appendTo('body');
        var width=proxy.width();
        proxy.remove();
        proxy=$('<div class="menutree-default-min-width"></div>').appendTo('body');
        var minwidth=proxy.width();
        proxy.remove();


        var t = $(ele);
        return $.extend({width:width,minwidth:minwidth},$.fn.combo.parseOptions(ele), $.parser.parseOptions(ele, ["width","height","prompt","nodeTextOverflow",{fit:'boolean'},{useCustomScrollbar:'boolean'}]));
    };
    $.fn.menutree.defaults = $.extend({}, $.fn.tree.defaults,{
        title: '',  //标题
        collapsible: false, //是否可折叠
        rootCollapsible: true, //根节点是否可折叠 
        width:'auto',
        height:'auto',
        fit:false,
        searchable:true,
        useCustomScrollbar:false, //是否启用自定义滚动条（仅 Chrome 内核生效）
        nodeTextOverflow:'', //节点文本溢出行为：ellipsis 截断并显示 tooltip，wrap 换行，其它保持现状
        animate:true,
        onlyOneExpanded:true  //同级只允许展开一个菜单组
        ,searchFields:''  //除text字段外 用于查询过滤的字段
        ,expandAllOnSearch:true  //搜索时是否展开所有
        ,collapseAllOnNoSearch:true  //不搜索时是否折叠所有
        ,accordion:false //是否是手风琴 
        ,onMenuClick:function(node){ //菜单点击事件

        },onMenuGroupClick:function(node){ //菜单组点击事件
            
        },onPanelCollapse:function(width){ //向左折叠事件 width折叠后宽度

        },onPanelExpand:function(width){ //向右展开事件 width展开后宽度

        }
    });
})(jQuery);