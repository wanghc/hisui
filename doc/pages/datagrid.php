<?php
// 防止直接访问
if (!defined('ACCESS_FROM_INDEX')) {
    http_response_code(403);
    die('Direct access forbidden.');
}
$PAGE_CONTEXT = $PAGE_CONTEXT ?? [];
?>
<!DOCTYPE html>
<html>
<head>
	<?php echo renderHisuiResources($PAGE_CONTEXT['version'],$PAGE_CONTEXT['title']); ?>
	<style>
		/*某列自适应高度*/
		/*td[field="desc"] div.datagrid-cell {
			white-space: normal;
		}*/
		/* td[field="desc"] div.datagrid-cell, .datagrid-cell-group{
			text-overflow: ellipsis;
			padding: 0 8px;
		} */
			label.radio, label.checkbox{
				margin-right:0px;
			}
			<?php 
			if($PAGE_CONTEXT['version']=="vben") {
				echo "#index9h,#index9c,#index10h,#index10c{display:none;}"; 
			}
			?>
	</style>
</head>
    <body>
	<h2>数据网格</h2>
	<h3>说明:</h3>
    <span>数据网格（datagrid）的列信息是定义在 &lt;thead>标记中，数据是定义在 &lt;tbody>标记中，确保为所有的数据列设置 field 名称。</span>
	<h4>查看表格数据格式：
	<pre class="prettyprint hide lang-js"><code>// 表格数据格式
{
	{
  rows:[
    {col1:value,col2:value,...},
    {col1:value,col2:value,...},
    ...  // 一页显示的数据
  ],
  footer:[{col1:value,col2:value,...}],       // 脚行数据，一般用于总计,footer为可选值
  total:10					// 总行数
}</code></pre></h4>
	<h3>如：默认表格(hisui-datagrid)</h3>	
	<div class="demo-exp-code entry-content">
		<div class="use-prettyprint hide lang-html">
			<table class="hisui-datagrid" title="" style="width:800px;height:400px" data-options="fixRowNumber:true,striped:true,rownumbers:true,headerCls:'panel-header-gray',fitColumns:true,singleSelect:true,pagination:true">
				<thead>   
					<tr>   
						<th data-options="field:'code',width:20">编码</th>   
						<th data-options="field:'name',width:20">姓名</th>   
						<th data-options="field:'price',width:20">科室</th>
						<th data-options="field:'num',width:20">诊断</th>
						<th data-options="field:'note',width:20">代码</th>
						<th data-options="field:'re'">原因</th>   
					</tr>   
				</thead>   
				<tbody>   
					<tr>   
						<td>001</td><td>王小二</td><td>内三科</td><td>感觉</td><td>name1</td><td>2323</td>   
					</tr>   
					<tr>   
						<td>002</td><td>王小二</td><td>内三科</td><td>感冒</td><td>name1</td><td>2323</td>  
					</tr>
					<tr>   
						<td>001</td><td>王小二</td><td>内三科</td><td>感冒</td><td>name1</td><td>2323</td>   
					</tr>
					<tr>   
						<td>001</td><td>王小二</td><td>内三科</td><td>感冒</td><td>name1</td><td>2323</td>   
					</tr>
					<tr>   
						<td>001</td><td>王小二</td><td>内三科</td><td>感冒</td><td>name1</td><td>2323</td>   
					</tr>
					<tr>   
						<td>001</td><td>王小二</td><td>内三科</td><td>感觉</td><td>name1</td><td>2323</td>   
					</tr>
					<tr>   
						<td>001</td><td>王小二</td><td>内三科</td><td>感觉</td><td>name1</td><td>2323</td>   
					</tr>
				</tbody>   
			</table>
		</div>
	</div>
	<h3>一、编辑灰色表格(<code>headerCls:'panel-header-gray'</code>)</h3>
	<div class="demo-exp-code entry-content">
		<div class="use-prettyprint hide lang-html">
			<table id='mytb' class="hisui-datagrid" title="" style="width:600px;height:320px" 
			data-options="autoSizeColumn:false,fitColumns:true,striped:true,headerCls:'panel-header-gray',
			singleSelect:true,
			pagination:true,toolbar: [{
				iconCls: 'icon-edit',
				text:'',
				handler: function(){var jqobj = $('#mytb');var curInd =jqobj.datagrid('getRowIndex',jqobj.datagrid('getSelected')) ;$('#mytb').datagrid('beginEdit',curInd);}
			},{
				iconCls: 'icon-add',
				text:'',
				handler: function(){var jqobj = $('#mytb');var curInd =jqobj.datagrid('getRowIndex',jqobj.datagrid('getSelected')) ;$('#mytb').datagrid('endEdit',curInd)}
			},{
				iconCls: 'icon-cancel',
				text:'',
				disabled:true,
				handler: function(){var jqobj = $('#mytb');var curInd =jqobj.datagrid('getRowIndex',jqobj.datagrid('getSelected')) ;$('#mytb').datagrid('deleteRow',curInd)}
			},{
				iconCls:'icon-set-col',
				text:'修改列标题',
				handler:function(){var jqobj = $('#mytb');jqobj.datagrid('setColumnTitle',{'datetime':'时间(新)','code':'代码(新)'})}
			},{
				iconCls: 'icon-help',
				text:'帮助',
				handler: function(){alert('你点击了帮助按钮')}
			}],onHeaderContextMenu:function(){alert(111);},onDblClickHeader:function(){console.log(arguments)},onDblClickRow:function(){console.log(arguments)}
			">   
				<thead>   
					<tr>   
						<th data-options="field:'code',width:40">编码</th>   
						<th data-options="field:'name',width:40,editor:{type:'text'}">姓名</th>   
						<th data-options="field:'price',width:50">就诊科室</th>
						<th data-options="field:'num',width:60">诊断</th>
						<th data-options="field:'note',width:50,editor:{type:'validatebox',options:{required:true}}">名称</th>
						<th data-options="field:'re',width:70,editor:{type:'datebox'}">日期</th>   
						<th data-options="field:'datetime',width:110,editor:{type:'datetimebox'}">日期与时间</th>   
					</tr>   
				</thead>   
				<tbody>   
					<tr>   
						<td>001</td><td>王小二</td><td>内三科</td><td>支气管肺炎</td><td>name1</td><td>2018-01-02</td><td>2018-01-02 12:08:50</td>   
					</tr>   
					<tr>   
						<td>002</td><td>李四</td><td>内三科</td><td>叶间胸膜炎</td><td>name1</td><td>2018-01-02</td><td>2018-01-02 12:00:00</td>
					</tr>
					<tr>   
						<td>003</td><td>张三</td><td>内三科</td><td>大叶性肺炎</td><td>name1</td><td>2018-01-02</td><td>2018-01-02 12:00:00</td>
					</tr>
					<tr>   
						<td>004</td><td>刘小五</td><td>内三科</td><td>感冒</td><td>name1</td><td>2018-01-02</td><td>2018-01-02 12:00:00</td>  
					</tr>
					<tr>   
						<td>005</td><td>朱小六</td><td>内三科</td><td>肺结核</td><td>name1</td><td>2018-01-02</td><td>2018-01-02 12:00:00</td>   
					</tr>   
					<tr>   
						<td>001</td><td>王小二</td><td>内三科</td><td>支气管肺炎</td><td>name1</td><td>2018-01-02</td><td>2018-01-02 12:08:50</td>   
					</tr>   
					<tr>   
						<td>002</td><td>李四</td><td>内三科</td><td>叶间胸膜炎</td><td>name1</td><td>2018-01-02</td><td>2018-01-02 12:00:00</td>
					</tr>
					<tr>   
						<td>003</td><td>张三</td><td>内三科</td><td>大叶性肺炎</td><td>name1</td><td>2018-01-02</td><td>2018-01-02 12:00:00</td>
					</tr>
					<tr>   
						<td>004</td><td>刘小五</td><td>内三科</td><td>感冒</td><td>name1</td><td>2018-01-02</td><td>2018-01-02 12:00:00</td>  
					</tr>
					<tr>   
						<td>005</td><td>朱小六</td><td>内三科</td><td>肺结核</td><td>name1</td><td>2018-01-02</td><td>2018-01-02 12:00:00</td>   
					</tr>   
					<tr>   
						<td>001</td><td>王小二</td><td>内三科</td><td>支气管肺炎</td><td>name1</td><td>2018-01-02</td><td>2018-01-02 12:08:50</td>   
					</tr>   
					<tr>   
						<td>002</td><td>李四</td><td>内三科</td><td>叶间胸膜炎</td><td>name1</td><td>2018-01-02</td><td>2018-01-02 12:00:00</td>
					</tr>
					<tr>   
						<td>003</td><td>张三</td><td>内三科</td><td>大叶性肺炎</td><td>name1</td><td>2018-01-02</td><td>2018-01-02 12:00:00</td>
					</tr>
					<tr>   
						<td>004</td><td>刘小五</td><td>内三科</td><td>感冒</td><td>name1</td><td>2018-01-02</td><td>2018-01-02 12:00:00</td>  
					</tr>
					<tr>   
						<td>005</td><td>朱小六</td><td>内三科</td><td>肺结核</td><td>name1</td><td>2018-01-02</td><td>2018-01-02 12:00:00</td>   
					</tr>   
				</tbody>   
			</table>
		</div>
	</div>
	<h3>二、自定义表格工具栏(<code>toolbar:'#custtb'</code>) </h3>
	<div class="demo-exp-code entry-content"> 
		<div class="use-prettyprint hide lang-html">
			<div id="custtb" >
				
				
				<a href="javascript:void(0)" class="hisui-linkbutton" data-options="iconCls:'icon-save',plain:true">保存</a>
				
				<a href="javascript:void(0)" id="menubtn-toolbar" class="hisui-menubutton menubutton-toolbar"  data-options="menu:'#mm-toolbar',iconCls:'icon-add-note'">其他</a>
				<div id="mm-toolbar" style="width:100px;">   
					<div onclick="console.log('停止');">停止</div>   
					<div onclick="console.log('作废');">作废</div>     
				</div>
			</div>
			<table id='mytb2' class="hisui-datagrid" title="" style="width:600px;height:140px" data-options="iconCls:'icon-panel-brand',headerCls:'panel-header-gray',pagination:true,striped:true,
				toolbar:'#custtb',onHeaderContextMenu:function(){alert(111);},onDblClickHeader:function(){console.log(arguments)},
				onDblClickRow:function(){console.log(arguments)}">   
				<thead>   
					<tr>   
						<th data-options="field:'code'">编码</th>   
						<th data-options="field:'name'">名称</th>   
						<th data-options="field:'price'">价格</th>
						<th data-options="field:'num'">数量</th>
						<th data-options="field:'note'">描述</th>
						<th data-options="field:'re',editor:{type:'datebox'}">日期</th>   
						<th data-options="field:'datetime',editor:{type:'datetimebox'}">日期与时间</th>   
					</tr>   
				</thead>   
				<tbody>    
				</tbody>   
			</table>
		</div>
	</div>
	<h3>三、通过JS代码定义表格(表格中tip实现<code>20180827</code>)</h3>
	<div class="demo-exp-code entry-content">
		<div class="use-prettyprint hide lang-html">
			<table id="mytable3"></table>
		</div>
		<script type="text/javascript" class="use-prettyprint hide lang-js">
			$(function(){
				$HUI.datagrid('#mytable3',{
					onBeforeUnselect:function(rowIndex,rowData){
						console.log("onBeforeUnselect  arg1 = "+rowIndex + ",  arg2: " + JSON.stringify(rowData));
					},
					onBeforeSelect:function(rowIndex,rowData){
						console.log("onBeforeSelect  arg1 = "+rowIndex + ",  arg2: " + JSON.stringify(rowData));
						//return false; //返回false则结束选中动作
					},
					onSelect:function(rowIndex,rowData){
						console.log("onSelect  arg1 = "+rowIndex + ",  arg2: " + JSON.stringify(rowData));
					},
					onBeforeCheck:function(ind,row){
						console.log('onBeforeCheck',ind,row)
						if(ind==0){
							$.messager.popover({msg:'第一行不能选中',type:'error'})
							return false;
						} 
					},
					// onBeforeUncheck:function(ind,row){
					// 	console.log('onBeforeUncheck',ind,row)
					// 	if(ind==1) {
					// 		$.messager.popover({msg:'第二行不能取消选中',type:'error'})
					// 		return false;
					// 	} 
					// },
					onLoadSuccess:function(data){
						$.each(data.rows,function(i,row){
							$("#mytable3").datagrid('beginEdit',i);
						});
						
						//$(this).datagrid('columnMoving');
						/*$('.mytooltip').tooltip({
							trackMouse:true,
							onShow:function(e){
								$(this).tooltip('tip').css({
									width:250 ,top:e.pageY+20,left:e.pageX-(250/2)
								});
						}});*/
					},
					//nowrap:false,
					//autoSizeColumn:false,
					//fitColumns:true,
					striped:true,iconCls:'icon-panel-brand',
					
					showFooter:true,
					loadFilter:function(data){ 
						if(data.footer && data.footer.length>0){
							data.footer[0]["code"] = "合计";
						}
						return data;
					},
					frozenColumns:[[
						{field:'ck',title:'选择',editor:{type:'icheckbox'},align:'center'},
						{field:'id',title:'ID',width:40},
						{field:'code',title:'代码',width:80,showTip:true,tipWidth:100,tipPosition:"top"},
					]],
					columns:[[
						
						{field:'name',title:'描述',width:60,showTip:true,tipWidth:100,tipPosition:"right"},
						{field:'price',title:'价格',width:60,align:'right'},
						{field:'desc',title:'说明',width:332,showTip:true,tipWidth:450,tipTrackMouse:true,styler: function(value,row,index){
								return 'text-overflow:ellipsis;';							
						}} /*,formatter:function(value,row,index){
							if (value) return '<span class="mytooltip" title="'+value+'">'+value+'</span>'
						}*/
					]],
					data:{
						rows:[
						{id:'1',code:'Banana',name:'香蕉',price:'2.50',desc:'香蕉（学名：Musa nana Lour.）芭蕉科芭蕉属植物，又指其果实，热带地区广泛种植。香蕉味香、富含营养，植株为大型草本，从根状茎发出，由叶鞘下部形成高3～6公尺(10～20尺)的假杆；叶长圆形至椭圆形，有的长达3～3.5公尺(10～11.5尺)，宽65公分(26寸)，10～20枚簇生茎顶。穗状花序下垂 [1]  ，由假杆顶端抽出，花多数，淡黄色；果序弯垂，结果10～20串，约50～150个。植株结果后枯死，由根状茎长出的吸根继续繁殖，每一根株可活多年。原产亚洲东南部，台湾、海南、广东、广西等均有栽培。'},
						{id:'2',code:'Apple',name:'苹果',price:'2.50',desc:'苹果（学名：Malus pumila）是水果的一种，是蔷薇科苹果亚科苹果属植物，其树为落叶乔木。苹果的果实富含矿物质和维生素，是人们经常食用的水果之一。苹果是一种低热量食物，每100克只产生60千卡热量。苹果中营养成分可溶性大，易被人体吸收，故有“活水”之称。其有利于溶解硫元素，使皮肤润滑柔嫩 [1]  。据说“每天一苹果，医生远离我”。'},
						{id:'3',code:'Bear',name:'梨',price:'5.50',desc:'梨，通常品种是一种落叶乔木或灌木，极少数品种为常绿，属于被子植物门双子叶植物纲蔷薇科苹果亚科。叶片多呈卵形，大小因品种不同而各异。花为白色，或略带黄色、粉红色，有五瓣。果实形状有圆形的，也有基部较细尾部较粗的，即俗称的“梨形”；不同品种的果皮颜色大相径庭，有黄色、绿色、黄中带绿、绿中带黄、黄褐色、绿褐色、红褐色、褐色，个别品种亦有紫红色；野生梨的果径较小，在1到4厘米之间，而人工培植的品种果径可达8厘米，长度可达18厘米'},
						{id:'4',code:'orange',name:'橙子',price:'3.50',desc:'橙子（学名：Citrus sinensis 英语：orange），是芸香科柑橘属植物橙树的果实，亦称为黄果、柑子、金环、柳丁。橙子是一种柑果，有很高的食用，药用价值。'},
						{id:'5',code:'tangerine',name:'橘子',price:'4.50',desc:'橘（英语：Mandarin orange；学名：Citrus reticulata）是芸香科柑橘属的一种水果。“橘”（jú）和“桔”（jú）都是现代汉语规范字，然“桔”作橘子一义时，为“橘”的俗写。在广东的一些方言中二字同音，“桔”也曾做过“橘”的二简字。闽南语称橘为柑仔。西南官话区的各方言中呼为“柑子”或“柑儿”。'},
						{id:'6',code:'Mango',name:'芒果',price:'4.60',desc:'芒果是杧果 [1]  （中国植物志）的通俗名（拉丁学名：Mangifera indica L.），芒果是一种原产印度的漆树科常绿大乔木，叶革质，互生；花小，杂性，黄色或淡黄色，成顶生的圆锥花序。核果大，压扁，长5-10厘米，宽3-4.5厘米，成熟时黄色，味甜，果核坚硬。'},
						{id:'7',code:'Watermelon',name:'西瓜',price:'2.40',desc:'西瓜（学名：Citrullus lanatus (Thunb.) Matsum. et Nakai）一年生蔓生藤本；茎、枝粗壮，具明显的棱。卷须较粗壮，具短柔毛，叶柄粗，密被柔毛；叶片纸质，轮廓三角状卵形，带白绿色，两面具短硬毛，叶片基部心形。雌雄同株。雌、雄花均单生于叶腋。雄花花梗长3-4厘米，密被黄褐色长柔毛；花萼筒宽钟形；花冠淡黄色；雄蕊近离生，花丝短，药室折曲。雌花：花萼和花冠与雄花同；子房卵形，柱头肾形。果实大型，近于球形或椭圆形，肉质，多汁，果皮光滑，色泽及纹饰各式。种子多数，卵形，黑色、红色，两面平滑，基部钝圆，通常边缘稍拱起，花果期夏季。'},
						{id:'8',code:'litchi',name:'荔枝',price:'2.50',desc:'荔枝（学名：Litchi chinensis Sonn.）无患子科，荔枝属常绿乔木，高约10米。果皮有鳞斑状突起，鲜红，紫红。成熟时至鲜红色；种子全部被肉质假种皮包裹。花期春季，果期夏季。果肉产鲜时半透明凝脂状，味香美，但不耐储藏。分布于中国的西南部、南部和东南部，广东和福建南部栽培最盛。亚洲东南部也有栽培，非洲、美洲和大洋洲有引种的记录。 荔枝与香蕉、菠萝、龙眼一同号称“南国四大果品”。'},
						{id:'9',code:'Pineapple',name:'凤梨',price:'2.50',desc:'凤梨（学名：Ananas comosus (Linn.) Merr.），茎短。叶多数，莲座式排列，剑形，顶端渐尖，全缘或有锐齿，腹面绿色，背面粉绿色，边缘和顶端常带褐红色，生于花序顶部的叶变小，常呈红色。花序于叶丛中抽出，状如松球；苞片基部绿色，上半部淡红色，三角状卵形；萼片宽卵形，肉质，顶端带红色；花瓣长椭圆形，端尖，上部紫红色，下部白色。聚花果肉质。花期夏季至冬季。'},
						{id:'10',code:'Coconut',name:'椰子',price:'2.50',desc:'椰子（学名：Cocos nucifera L. ）棕榈科椰子属植物，植株高大，乔木状，高15-30米，茎粗壮，有环状叶痕，基部增粗，常有簇生小根。叶柄粗壮，花序腋生，果卵球状或近球形，果腔含有胚乳（即“果肉”或种仁），胚和汁液（椰子水），花果期主要在秋季。'}
						],
						footer:[{price:'33元'}],
						total:10
					},
					idField:'id',
					headerCls:'panel-header-gray',
					rownumbers:true,
					singleSelect:false,
					width:650,
					height:300,
					title:'水果单价表',
					toolbar:[],editable:true,
					shiftCheck:true
				})
			})		
		</script>
	</div>
	<h3>四、定制翻页条</h3>
	<div class="demo-exp-code entry-content">
		<div class="use-prettyprint hide lang-html">
			<table class="hisui-datagrid" style="width:600px;height:250px" 
			data-options="
			showPageList:false,
			showRefresh:false,
			afterPageText:'页,共{pages}页',
			beforePageText:'第',
			displayMsg:'显示{from}到{to}条，共{total}条',
			pagination:true">
			<thead>   
				<tr>   
					<th data-options="field:'code'">翻页条示例</th>
				</tr>
			</thead>
				
			</table>
		</div>
	</div>
	<h3>五、用在M中特有属性<code>2019-08-31</code></h3>
	<div class="demo-exp-code entry-content">
		可以定义<code>className</code>与<code>queryName</code>来生成columns
		<pre class="prettyprint hide lang-js"><code>$("#querydg").datagrid({
	//不用定义columns属性, 支持自定义列头
	className:"web.Test",
	queryName:"LookUp", 
	url:$URL+"?ClassName=web.Test&QueryName=LookUp&...",
	// 20220818 增加 方便实现默认定义列宽, 定义编辑功能
	// 如果有【界面列定义】,定义列信息会部分覆盖默认信息, 如果顺序,列宽。
	// 为可选项
	defaultsColumns:[
		{field:"TID",hidden:true},
		{field:'TIPAddr',width:150,editor:{type:'text'}},
		{field:'TMacAddr',width:150,editor:{type:'text'}},
		{field:'TCompName',width:150,editor:{type:'text'}},
		{field:'TNote',width:150,editor:{type:'text'}},
		{field:'TDisableLogon',width:60,formatter:function(val,row,index){
					if (val==1) return "禁用";
					else {return "可用"}
				},editor:{type:'checkbox',options:{on:1,off:0}}
		},
		{field:'TDisableLogonDate',width:150,editor:{type:'dateboxq'}},
		{field:'TDisableLogonTime',width:150,editor:{type:'timeboxq'}}
	],
	...
});</code></pre>
		如要对columns加工处理，可使用<code>onColumnsLoad(cm)</code>来加工columns
		<pre class="prettyprint hide lang-js"><code>$("#querydg").datagrid({
	className:"web.Test",
	queryName:"LookUp", 
	onColumnsLoad:function(cm){
		for (var i=0;i&lt;cm.length;i++){
			if(cm[i]['field']=="TStDate"){
				cm[i].formatter = function(val,row,index){
					return "日期"+val;
				}
				cm[i].styler=function(val,row,index){
					return 'color:red;';
				}
			}
		}
	},
	url:$URL+"?ClassName=web.Test&QueryName=LookUp&...",
	...
});</code></pre>
	</div>
	
	<h3>六、列头高度自定义及显示分割线<code>table-splitline</code></h3>
	<style>
		.dg6-header-row0{ height: 33px;} .dg6-header-row1{ height: 33px;} .dg6-header-row2{ height: 33px;}
	</style>
	<div class="demo-exp-code entry-content">
		<div>
			<table id="dg6"></table>
		</div>
		<pre class="prettyprint hide lang-html"><code>&lt;!--使用样式类 [.gridId-header-row行号] 来定义列头高度．如下-->
&lt;style> .dg6-header-row0{ height: 20px;} .dg6-header-row1{ height: 40px;} .dg6-header-row2{ height: 60px;} &lt;/style>
&lt;table id="dg6">&lt;/table></code></pre>
		<script type="text/javascript" class="use-prettyprint">
		$(function(){
			$('#dg6').datagrid({
				title:'地区',
				height:'400',width:900,
				bodyCls:'table-splitline',
				striped:true,iconCls:'icon-panel-brand',
				autoSizeColumn:true,fitColumns:true,
				toolbar:[],
				columns:[
					[
						{title:'行序号',field:'no',align:'center',halign:'center',rowspan:3}	
						,{title:'地区',align:'left',halign:'center',colspan:9}
					],[
						{title:'北京',align:'left',halign:'center',colspan:3},
						{title:'上海',align:'left',halign:'center',colspan:3},
						{title:'南昌',align:'left',halign:'center',colspan:3}
					],[
						{title:'朝阳区',field:'bjzy', align:'right',halign:'right',sortable:true,order:'asc',width:82},
						{title:'海淀区',field:'bjhd', align:'right',halign:'right',sortable:true,order:'asc',width:82},
						{title:'昌平区',field:'bjzp', align:'right',halign:'right',sortable:true,order:'asc',width:82},
						{title:'虹口区',field:'bjhk', align:'right',halign:'right',sortable:true,order:'asc',width:82},
						{title:'徐汇区',field:'bjxf', align:'right',halign:'right',sortable:true,order:'asc',width:82},
						{title:'宝山区',field:'bjbs', align:'right',halign:'right',sortable:true,order:'asc',width:82},
						{title:'西湖区',field:'bjsf', align:'right',halign:'right',sortable:true,order:'asc',width:82},
						{title:'红谷滩新区',field:'bjhgt', align:'right',halign:'right',sortable:true,order:'asc',width:82},
						{title:'高新区',field:'bjgx', align:'right',halign:'right',sortable:true}
					]
				],data:{total:5,rows:[
					{no:1,bjzy:1000,bjhd:200,bjzp:100,bjhk:90,bjxf:201,bjbs:202,bjsf:203,bjhgt:100,bjgx:99},
					{no:2,bjzy:1000,bjhd:200,bjzp:100,bjhk:90,bjxf:201,bjbs:202,bjsf:203,bjhgt:100,bjgx:99},
					{no:3,bjzy:1000,bjhd:200,bjzp:100,bjhk:90,bjxf:201,bjbs:202,bjsf:203,bjhgt:100,bjgx:99},
					{no:4,bjzy:1000,bjhd:200,bjzp:100,bjhk:90,bjxf:201,bjbs:202,bjsf:203,bjhgt:100,bjgx:99},
					{no:5,bjzy:1000,bjhd:200,bjzp:100,bjhk:90,bjxf:201,bjbs:202,bjsf:203,bjhgt:100,bjgx:99}
				]}
			});
		}); 
		</script>
	</div>
	<h3>七、行高适应示例(nowrap为false实现, false时性能下降)</h3>
	nowrap为false时组件会<code>自动为行上添加上下7px内边距</code>，无需再配置<code>bodyCls:'datagrid-body-padding7'</code>；不想加内边距时可配置<code>autoRowPadding:false</code>关闭
	<div class="demo-exp-code entry-content"> 
		<table id="mytable7"></table>
		<script type="text/javascript" class="use-prettyprint hide lang-js">
			$(function(){
				$HUI.datagrid('#mytable7',{
					autoSizeColumn:false,
					fitColumns:true,idField:'id',
					headerCls:'panel-header-gray',
					rownumbers:true,width:650,height:400,
					title:'属性列表',
					toolbar:[],
					striped:true,iconCls:'icon-panel-brand',
					nowrap:false,  /*此处为false*/
					columns:[[						
						{field:'code',title:'工号',width:50},
						{field:'name',title:'属性名',width:100,wordBreak:"break-all"},
						{field:'type',title:'类型',width:100},
						{field:'desc',title:'说明',width:200,wordBreak:"break-all"}  /*break-all 说明内容任意换行*/
					]],
					data:{
						rows:[
						{id:'1',code:'10',name:'checkOnSelect',type:'boolean',desc:'If true, the checkbox is checked/unchecked when the user clicks on a row. If false, the checkbox is only checked/unchecked when the user clicks exactly on the checkbox.This property is available since version 1.3.'},
						{id:'2',code:'11',name:'nowrap',type:'boolean',desc:'True to display data in one line. Set to true can improve loading performance.'},
						{id:'3',code:'12',name:'fitColumns',type:'boolean',desc:'True to auto expand/contract the size of the columns to fit the grid width and prevent horizontal scrolling.'},
						{id:'4',code:'13',name:'resizeHandle',type:'boolean',desc:'Resizing column position, Available value are: "left","right","both". When "right", users can resize columns by dragging the right edge of column headers, etc.This property is available since version 1.3.2.'}
						],
						total:10
					}
				})
			})		
		</script>
	</div>
	<h3>八、表格与列的fontSize,lineHeight属性演示</h3>
	<!-- 字体变小后，行高是从行数列view1与内容view2高度取最大值 , 即最小高度34px。即在nowrap:false时字体设置后行高才会变化-->
	<div class="demo-exp-code entry-content"> 
		<table id="mytable8"></table>
		<script type="text/javascript" class="use-prettyprint hide lang-js">
			$(function(){
				$HUI.datagrid('#mytable8',{
					autoSizeColumn:false,
					fitColumns:true,idField:'id',
					headerCls:'panel-header-gray',
					rownumbers:true,width:650,height:300,
					title:'属性列表',titleNoWrap:false,/*表头自动折行*/
					striped:true,iconCls:'icon-panel-brand',
					nowrap:false,
					fontSize:12, /*表格上设置字体大小*/
					lineHeight:12,
					columns:[[
						{field:'name',title:'属性名',width:100},
						{field:'type',title:'类型',width:100},
						{field:'desc',title:'说明',width:200,fontSize:10,lineHeight:14}
					]],
					data:{
						rows:[
						{id:'1',code:'10',name:'checkOnSelect',type:'boolean',desc:'If true, the checkbox is checked/unchecked when the user clicks on a row. If false, the checkbox is only checked/unchecked when the user clicks exactly on the checkbox.This property is available since version 1.3.'},
						{id:'2',code:'11',name:'nowrap',type:'boolean',desc:'True to display data in one line. Set to true can improve loading performance.'},
						{id:'3',code:'12',name:'fitColumns',type:'boolean',desc:'True to auto expand/contract the size of the columns to fit the grid width and prevent horizontal scrolling.'},
						{id:'4',code:'13',name:'resizeHandle',type:'boolean',desc:'Resizing column position, Available value are: "left","right","both". When "right", users can resize columns by dragging the right edge of column headers, etc.This property is available since version 1.3.2.'}
						],
						total:10
					}
				})
			})		
		</script>
	</div>

		<h3 id="index9h">九、蓝色表格演示(headerCls:'datagrid-header-blue')</h3>
		<div id="index9c" class="demo-exp-code entry-content">
			<table id="mytable10"></table>
			<script type="text/javascript" class="use-prettyprint hide lang-js">
				$(function(){
					$HUI.datagrid('#mytable10',{
						autoSizeColumn:false,
						fitColumns:true,idField:'id',
						bodyCls:'table-splitline-btm-hidden',
						headerCls:'datagrid-header-blue',
						rownumbers:true,width:650,height:300,
						title:'属性列表',titleNoWrap:false,/*表头自动折行*/
						striped:true,iconCls:'icon-panel-brand',
						nowrap:false,
						fontSize:12, /*表格上设置字体大小*/
						lineHeight:12,
						columns:[[
							{field:'ck',title:'sel',checkbox:true},
							{field:'name',title:'属性名',width:100},
							{field:'type',title:'类型',width:100},
							{field:'desc',title:'说明',width:200,fontSize:10,lineHeight:14}  /*列上设置字体大小*/
						]],
						data:{
							rows:[
							{id:'1',code:'10',name:'checkOnSelect',type:'boolean',desc:'If true, the checkbox is checked/unchecked when the user clicks on a row. If false, the checkbox is only checked/unchecked when the user clicks exactly on the checkbox.This property is available since version 1.3.'},
							{id:'2',code:'11',name:'nowrap',type:'boolean',desc:'True to display data in one line. Set to true can improve loading performance.'},
							{id:'3',code:'12',name:'fitColumns',type:'boolean',desc:'True to auto expand/contract the size of the columns to fit the grid width and prevent horizontal scrolling.'},
							{id:'4',code:'13',name:'resizeHandle',type:'boolean',desc:'Resizing column position, Available value are: "left","right","both". When "right", users can resize columns by dragging the right edge of column headers, etc.This property is available since version 1.3.2.'}
							],
							total:10
						}
					})
				})		
			</script>
		</div>

		<h3 id="index10h">十、白色背景灰边框表格(<code>bodyCls:'datagrid-body-border-gray'</code>)</h3>
		<div id="index10c" class="demo-exp-code entry-content" style="background-color: white;">
			<div class="use-prettyprint hide lang-html">
				<table class="hisui-datagrid" title="" style="width:800px;height:400px" data-options="fixRowNumber:true,
				
					striped:true
					,iconCls:'icon-panel-brand'
					
						,rownumbers:true,bodyCls:'datagrid-body-border-gray',fitColumns:true,singleSelect:true,pagination:true">
					<thead>   
						<tr>   
							<th data-options="field:'code',width:20">编码</th>   
							<th data-options="field:'name',width:20">姓名</th>   
							<th data-options="field:'price',width:20">科室</th>
							<th data-options="field:'num',width:20">诊断</th>
							<th data-options="field:'note',width:20">代码</th>
							<th data-options="field:'re'">原因</th>   
						</tr>   
					</thead>   
					<tbody>   
						<tr>   
							<td>001</td><td>王小二</td><td>内三科</td><td>感觉</td><td>name1</td><td>2323</td>   
						</tr>   
						<tr>   
							<td>002</td><td>王小二</td><td>内三科</td><td>感冒</td><td>name1</td><td>2323</td>  
						</tr>
						<tr>   
							<td>001</td><td>王小二</td><td>内三科</td><td>感冒</td><td>name1</td><td>2323</td>   
						</tr>
						<tr>   
							<td>001</td><td>王小二</td><td>内三科</td><td>感冒</td><td>name1</td><td>2323</td>   
						</tr>
						<tr>   
							<td>001</td><td>王小二</td><td>内三科</td><td>感冒</td><td>name1</td><td>2323</td>   
						</tr>
						<tr>   
							<td>001</td><td>王小二</td><td>内三科</td><td>感觉</td><td>name1</td><td>2323</td>   
						</tr>
						<tr>   
							<td>001</td><td>王小二</td><td>内三科</td><td>感觉</td><td>name1</td><td>2323</td>   
						</tr>
					</tbody>   
				</table>
			</div>
		</div>


		
	
	
	<!--测试加载本地数据,翻页条显示问题，需求号：1715492
		<h3>九、表格加载本地数据</h3>
	<table id="dg11" class="hisui-datagrid" title="科室列表" style="width:600px;height:300px" 
	data-options="rownumbers:true,headerCls:'panel-header-gray',pagination:true">
		<thead>   
			<tr>   
				<th data-options="field:'no',width:120">编码</th>   
				<th data-options="field:'code',width:120">代码</th>   
				<th data-options="field:'desc',width:120">科室</th>
			</tr>   
		</thead>
	</table>
	<a class="hisui-linkbutton" href="#" onclick="loadData();">load</a>
	<a class="hisui-linkbutton" href="#" onclick="clearData();">clear</a>
	<script type="text/javascript">
	function loadData(){
		var rows = [];
			for(var i=1; i<=45; i++){
				rows.push({
					no:'No'+i,
					code: 'Code '+i,
					desc:'内科'+i
				});
			}
			$("#dg11").datagrid({loadFilter:function(data){
				if (typeof data.length == 'number' && typeof data.splice == 'function') {
					data = {
						total: data.length,
						rows: data
					}
				}
				var dg = $(this);
				var opts = dg.datagrid('options');
				var pager = dg.datagrid('getPager');				
				if (!data.originalRows) {
					data.originalRows = data.rows;
				}				
				if (!opts.pagination)
					return data;
				pager.pagination({
					onSelectPage: function (pageNum, pageSize) {
						opts.pageNumber = pageNum;
						opts.pageSize = pageSize;
						pager.pagination('refresh', {
							pageNumber: pageNum,
							pageSize: pageSize
						});
						dg.datagrid('loadData', data);
					}
				});				
				if (data.originalRows.length<=opts.pageSize) opts.pageNumber=1;  
				if ((data.originalRows.length>opts.pageSize)&&(data.originalRows.length<=((opts.pageNumber-1)*opts.pageSize))) {
					opts.pageNumber = Math.ceil(data.originalRows.length/opts.pageSize);
				}
				var start = (opts.pageNumber - 1) * parseInt(opts.pageSize);
				var end = start + parseInt(opts.pageSize);
				data.rows = (data.originalRows.slice(start, end));
				return data;
				}
			}).datagrid('loadData', rows);
	}
	function clearData(){
		$("#dg11").datagrid('loadData',[]);
	}
	</script>-->
	<table class="table">
		<tr class="protitle">
			<th>属性</th>
			<th>说明</th>
			<th>默认值</th>
			<th></th>
		</tr>
		<tr>
			<td>fitColumns</td>
			<td>列自动适应</td>
			<td>none</td>
			<td>
				为true时，<code>一定要表格的每一列都给上width值</code>，以便自动按比例缩放。
				如果某一列不给宽度，会以width:auto宽度来自动展开，其它指定宽度的列再按等比缩放宽度。（但此方式在某些情况下会出现列头不能对齐问题）
			</td>
		</tr>
		<tr>
			<td>autoSizeColumn</td>
			<td>是否自动计算列属性</td>
			<td>true</td>
			<td>如果不用请设置成false。严重影响效率</td>
		</tr>
		<tr>
			<td>showRefresh</td>
			<td>是否显示翻页条上的刷新按钮</td>
			<td>true</td>
			<td></td>
		</tr>
		<tr>
			<td>showPageList</td>
			<td>是否显示翻页条上的下拉行列表</td>
			<td>true</td>
			<td></td>
		</tr>
		<tr>
			<td>afterPageText</td>
			<td>翻页条上输入框后-显示信息</td>
			<td>页,共{pages}页</td>
			<td>值为''，则不显示信息</td>
		</tr>
		<tr>
			<td>beforePageText</td>
			<td>翻页条上输入框前-显示信息</td>
			<td>第</td>
			<td>值为''，则不显示信息</td>
		</tr>
		<tr>
			<td>displayMsg</td>
			<td>显示信息</td>
			<td>显示 {from} 到 {to} ,从 {total} 条记录</td>
			<td>值为''，则不显示信息</td>
		</tr>
		<tr>
			<td>fixRowNumber</td>
			<td>让行号列自适应宽度。<code>rownumbers</code>为<code>true</code>时有效.</td>
			<td>false</td>
			<td>值为true时，行号列自适应宽度。<code>(20180822)</code></td>
		</tr>
		<tr>
			<td>showTip</td>
			<td>列属性，当为true时,鼠标移入时弹出提示层，见例3</td>
			<td>false</td>
			<td>默认为false</td>
		</tr>
		<tr>
			<td>tipWidth</td>
			<td>列属性，定义鼠标移入时弹出提示层的宽度，见例3</td>
			<td>300</td>
			<td>默认为300px</td>
		</tr>
		<tr>
			<td>tipPosition</td>
			<td>列属性，定义鼠标移入时弹出提示层的位置，见例3</td>
			<td>'bottom'</td>
			<td>'top','bottom','left','right'<code>(20210105)</code></td>
		</tr>
		<tr>
			<td>tipTrackMouse</td>
			<td>列属性，定义鼠标移入时弹出的提示层是否跟随鼠标，见例3</td>
			<td>false</td>
			<td>true或false,默认为false<code>(20210105)</code></td>
		</tr>
		<tr>
			<td>btoolbar</td>
			<td>底部工具栏。与toolbar对应,只是位置变到列表的底部</td>
			<td>null</td>
			<td>默认不显示。<code>(20190510)</code></td>
		</tr>
		<tr>
			<td>className</td>
			<td>m中类名</td>
			<td>""</td>
			<td>默认为空。非常规属性。<code>(20190829)</code></td>
		</tr>
		<tr>
			<td>queryName</td>
			<td>m中query名</td>
			<td>""</td>
			<td>默认为空。非常规属性。通过className与queryName生成columns，且能自定义列属性。<code>(20190829)</code></td>
		</tr>
		<tr>
			<td>defaultsColumns</td>
			<td>默认列定义。可选项</td>
			<td>null</td>
			<td>非常规属性。与通过className与queryName生成`cm`合并成新的columns。<code>(20220818)</code></td>
		</tr>
		<tr>
			<td>fontSize</td>
			<td>设计表格内容字体大小</td>
			<td>""</td>
			<td>默认为空。如fontSize:10则表格内容字段大小为10px。在nowrap:false时字体设置后表格行高会变化<code>(20200824)</code></td>
		</tr>
		<tr>
			<td>lineHeight</td>
			<td>设计表格内容字体行高</td>
			<td>""</td>
			<td>默认为空。如lineHeight:10则表格内容行高为10px<code>(20201126)</code></td>
		</tr>
		<tr>
			<td>autoRowPadding</td>
			<td>nowrap为false时是否自动添加行高内边距样式</td>
			<td>true</td>
			<td>nowrap:false(行高自动适应)时组件自动为表格body加<code>datagrid-body-padding7</code>类，单元格上下7px内边距（仅 pure/vben 主题提供该样式）；设为false可关闭<code>(20261201)</code></td>
		</tr>
		<tr>
			<td>titleNoWrap</td>
			<td>表头不折行</td>
			<td>true</td>
			<td>默认不折行。值为false时自动折行<code>20200824</code></td>
		</tr>
		<tr>
			<td>clicksToEdit</td>
			<td>编辑行点击动作配置</td>
			<td>0</td>
			<td>0表示默认无动作，1单击编辑，2双击编辑<code>20200907</code></td>
		</tr>
		<tr>
			<td>shiftCheck</td>
			<td>shift连选功能配置</td>
			<td>false</td>
			<td>true时，按中[Shift+鼠标左键]连选多行<code>20210923</code></td>
		</tr>
		<tr>
			<td>singleRequest</td>
			<td>是否只保留最后一个请求</td>
			<td>false</td>
			<td>true时,只保留最后一个请求<code>2021-11-10</code></td>
		</tr>
		<tr>
			<td>loadBeforeClearSelect</td>
			<td>加载数据前是否清空选中，去除全选勾</td>
			<td>false</td>
			<td>true时,在加载数据前清空所有选中<code>20220126</code></td>
		</tr>
		<tr>
			<td>columnsUrl</td>
			<td>获得表格列定义数据路径,返回的json格式为:{"cm":[{"field":"Code","title":"代码"},{...}],"pageSize":15,"originPage":"xx.csp"}。<br/>会把cm重写到columns及defaultColumns中</td>
			<td>null</td>
			<td>可选,优先于columns属性<code>(20221101)</code></td>
		</tr>
		<tr>
			<td>editColumnsPage</td>
			<td>编辑列定义界面路径</td>
			<td>null</td>
			<td>可选,定义后双击列头会弹出此界面<code>(20221101)</code></td>
		</tr>
		<tr>
			<td>editColumnsGrantUrl</td>
			<td>判断是否有权力编辑列定义路径,返回1表示有权限</td>
			<td>null</td>
			<td>可选,定义后在双击列头时,会通过此链接判断是否有权限弹出editColumnsPage界面<code>(20221101)</code></td>
		</tr>
		<tr>
			<td>clearSelectionsOnload</td>
			<td>数据加载后清除选中信息</td>
			<td>false</td>
			<td>可选项,防止全选勾及选中信息带入下一页<code>20230824</code></td>
		</tr>
		<tr>
			<td>refLinkButton</td>
			<td>关联按钮的jQuery选择器</td>
			<td>null</td>
			<td>如配置'#Find'，配置后会联动Id为Find的按钮禁用状态<code>20231211</code></td>
		</tr>
		<tr class="mthtitle">
			<th>方法名</th>
			<th>说明</th>
			<th>入参</th>
			<th></th>
		</tr>
		<tr>
			<td>setColumnTitle</td>
			<td>重设置列头标题</td>
			<td>colOpt</td>
			<td>如:{'datatime':'时间列标题','code':'代码列标题'}<code>(20181009)</code></td>
		</tr>
		<tr>
			<td>getEditingIndex</td>
			<td>获得表格当前编辑行索引</td>
			<td>undefined</td>
			<td>返回编辑行，从0开始<code>(20200907)</code></td>
		</tr>
		<tr>
			<td>uncheckAll</td>
			<td>取消表格当前页的所有勾选</td>
			<td>isAllPage</td>
			<td>入参为true可以取消所有页的勾选<code>(20230208)</code></td>
		</tr>
		<tr>
			<td>unselectAll</td>
			<td>取消表格当前页的所有选中</td>
			<td>isAllPage</td>
			<td>入参为true可以取消所有页的选中<code>(20230208)</code></td>
		</tr>
		<tr>
			<td>getCheckboxRows</td>
			<td>获得某列的所有勾选的记录</td>
			<td>fieldName</td>
			<td>返回rows<code>(20230711)</code></td>
		</tr>
		<tr class="evttitle">
			<th>事件名</th>
			<th>说明</th>
			<th>入参</th>
			<th></th>
		</tr>
		<tr>
			<td>onDblClickHeader</td>
			<td>双击列头事件</td>
			<td>e,field</td>
			<td></td>
		</tr>
		<tr>
			<td>onBeforeSelect</td>
			<td>选中行之前触发，返回false时，取消动作。</td>
			<td>rowIndex,rowData</td>
			<td>rowIndex为行索引，从0开始</td>
		</tr>
		<tr>
			<td>onBeforeUnselect</td>
			<td>取消选中行之前触发，返回false时，取消动作。</td>
			<td>rowIndex,rowData</td>
			<td>rowIndex为行索引，从0开始</td>
		</tr>
		<tr>
			<td>onBeforeCheck</td>
			<td>用户勾选一行之前触发，返回false时，取消动作。</td>
			<td>rowIndex,rowData</td>
			<td>rowIndex为行索引，从0开始</td>
		</tr>
		<tr>
			<td>onBeforeUncheck</td>
			<td>当用户取消勾选一行之前触发，返回false时，取消动作。</td>
			<td>rowIndex,rowData</td>
			<td>rowIndex为行索引，从0开始</td>
		</tr>
		<tr>
			<td>onHighlightRow</td>
			<td>高亮行事件</td>
			<td>rowIndex,rowData</td>
			<td></td>
		</tr>
		<tr>
			<td>onColumnsLoad</td>
			<td>获得columns后触发事件</td>
			<td>cm</td>
			<td>配置className与queryName后有效<code>2019-09-31</code></td>
		</tr>
		<tr>
			<td>onInitBefore</td>
			<td>用于在表格生成前修改上下文</td>
			<td>options</td>
			<td>当前this指向datagrid<code>(20221101)</code></td>
		</tr>
		<tr class="protitle">
			<th>列配置项</th>
			<th>说明</th>
			<th>默认值</th>
			<th>描述</th>
		</tr>
		<tr>
			<td>wordBreak</td>
			<td>在nowrap为false时，列内容换行规则</td>
			<td>null</td>
			<td>任意截断：'break-all',完整单词截断：'break-word'<code>2020-08-19</code></td>
		</tr>
		<tr>
			<td>fontSize</td>
			<td>当前列内容字体大小</td>
			<td>""</td>
			<td>默认为空。如fontSize:10则表格内容字段大小为10px。在nowrap:false时字体设置后表格行高会变化<code>(20200824)</code></td>
		</tr>
		<tr>
			<td>lineHeight</td>
			<td>当前列内容字体行高</td>
			<td>""</td>
			<td>默认为空。如lineHeight:10则表格内容行高为10px<code>(20201126)</code></td>
		</tr>
		<tr>
			<td>showTip</td>
			<td>列属性,当为true时,鼠标移入某单元格时,弹出提示层,内容为当前单元格内容。见例3-说明列</td>
			<td>false</td>
			<td>默认为false</td>
		</tr>
		<tr>
			<td>showTipFormatter</td>
			<td>列属性,当配置为函数时,会在鼠标移入单元格时,弹出提示层, 提示层内容为当前函数的返回值。见例3-描述列<code>20220706</code></td>
			<td>null</td>
			<td>函数入参function(row,rowIndex){},返回文本或html片段</td>
		</tr>
		<tr>
			<td>tipWidth</td>
			<td>列属性，定义鼠标移入时弹出提示层的宽度，见例3</td>
			<td>300</td>
			<td>默认为300px</td>
		</tr>
		<tr>
			<td>tipPosition</td>
			<td>列属性，定义鼠标移入时弹出提示层的位置，见例3</td>
			<td>'bottom'</td>
			<td>'top','bottom','left','right'<code>(20210105)</code></td>
		</tr>
		<tr>
			<td>tipTrackMouse</td>
			<td>列属性，定义鼠标移入时弹出的提示层是否跟随鼠标，见例3</td>
			<td>false</td>
			<td>true或false,默认为false<code>(20210105)</code></td>
		</tr>
		<tr>
			<td>headerCheckbox</td>
			<td>列头上显示勾选框。勾选时会把当前列中所有checkbox勾中。</td>
			<td>false</td>
			<td>true时显示<code>(20230711)</code></td>
		</tr>	
	</table>
	<prettyprint />	
</body>
</html>