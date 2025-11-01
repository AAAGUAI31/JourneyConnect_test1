<?php
defined('IN_IA') or exit ('Access Denied');

class Core extends WeModuleSite
{

    public function getMainMenu()
    {
        global $_W, $_GPC;
           
        $do = $_GPC['do'];
        $navemenu = array();
        $cur_color = ' style="color:#d9534f;" ';
        $navemenu[0] = array(
                'title' => '<a href="index.php?c=site&a=entry&op=display&do=setup&m=ss48_match&dos=about" class="panel-title wytitle" id="yframe-0"><icon style="color:#8d8d8d;" class="fa fa-cog"></icon>  系统设置</a>',
                'items' => array(
                    1 => $this->createMainMenu('关于我们', $do, 'about', ''),
                    2 => $this->createMainMenu('版权管理', $do, 'cop', ''), 
                    4 => $this->createMainMenu('分享转发', $do, 'share', ''),
                   	5 => $this->createMainMenu('交友设置', $do, 'fred', ''),
                    6 => $this->createMainMenu('模板消息', $do, 'tid', ''),  
                    8 => $this->createMainMenu('骗审设置', $do, 'pian', ''),
                    11 => $this->createMainMenu('支付设置', $do, 'pay', ''),                                             
                )
        );
       $navemenu[1] = array(
                'title' => '<a href="index.php?c=site&a=entry&op=display&do=focus&m=ss48_match&op=display" class="panel-title wytitle" id="yframe-1"><icon style="color:#8d8d8d;" class="fa fa-newspaper-o"></icon>  幻灯片</a>',
                'items' => array(
                    0 => $this->createMainMenu_('幻灯片管理 ', $do, 'display', ''),
                    1 => $this->createMainMenu_('添加幻灯片 ', $do, 'create', ''),                   
                )
        );
       

         $navemenu[3] = array(
                'title' => '<a href="index.php?c=site&a=entry&op=display&do=user&m=ss48_match&op=display" class="panel-title wytitle" id="yframe-3"><icon style="color:#8d8d8d;padding-right:10px" class="fa fa-users"></icon> 用户管理</a>',
                'items' => array(
                    0 => $this->createMainMenu_('用户列表 ', $do, 'display', ''),
                    1 => $this->createMainMenu_('VIP用户列表 ', $do, 'vip', ''),
                    2 => $this->createMainMenu_('认证申请列表 ', $do, 'auth', ''),
                    3 => $this->createMainMenu_('余额明细 ', $do, 'yue', ''),
                    4 => $this->createMainMenu_('导入用户 ', $do, 'csv', ''),   
                    5 => $this->createMainMenu_('群发消息 ', $do, 'qunfa', ''),
                    6 => $this->createMainMenu_('圈子动态', $do, 'quanzi', ''),
                )
        );
         $navemenu[4] = array(
                'title' => '<a href="index.php?c=site&a=entry&op=display&do=gift&m=ss48_match&op=giftlist" class="panel-title wytitle" id="yframe-4"><icon style="color:#8d8d8d;" class="fa fa-newspaper-o"></icon> 交友管理</a>',
                'items' => array(
                    0 => $this->createMainMenu_('礼物管理 ', $do, 'giftlist', ''),
                    1 => $this->createMainMenu_('添加礼物 ', $do, 'giftcreate', ''),
                    2 => $this->createMainMenu_('活动管理 ', $do, 'activity', ''), 
                    3 => $this->createMainMenu_('添加管理 ', $do, 'addact', ''),                   
                )
    	);
       $navemenu[5] = array(
            'title' => '<a href="index.php?c=site&a=entry&op=display&do=address&m=ss48_match&op=display" class="panel-title wytitle" id="yframe-5"><icon style="color:#8d8d8d;" class="fa fa-compass"></icon>地址管理</a>',
            'items' => array(
                0 => $this->createMainMenu_('地址管理', $do, 'display', ''),
                1 => $this->createMainMenu_('添加地址 ', $do, 'create', ''),
            )
        );
        $navemenu[6] = array(
                'title' => '<a href="index.php?c=site&a=entry&op=display&do=adv&m=ss48_match&op=display" class="panel-title wytitle" id="yframe-6"><icon style="color:#8d8d8d;" class="fa fa-compass"></icon> &nbsp; 广告主</a>',
                'items' => array(
                    0 => $this->createMainMenu_('广告主管理 ', $do, 'display', ''),
                    1 => $this->createMainMenu_('添加广告主 ', $do, 'create', ''),                 
                )
        );
        return $navemenu;
    }

       public function getMainMenu2()
    {
       
    }
   
    public function getNaveMenu($city, $action)
    {  
       
    }

        function createWebUrl2($do, $query = array()) {
        $query['do'] = $do;
        $query['m'] = strtolower($this->modulename);
      
        return $this->wurl('site/entry', $query);
    }

    function wurl($segment, $params = array()) {
      
    list($controller, $action, $do) = explode('/', $segment);
    $url = './city.php?';
    if (!empty($controller)) {
        $url .= "c={$controller}&";
    }
    if (!empty($action)) {
        $url .= "a={$action}&";
    }
    if (!empty($do)) {
        $url .= "do={$do}&";
    }
    if (!empty($params)) {
        $queryString = http_build_query($params, '', '&');
        $url .= $queryString;
    }
    return $url;
}

    function createCoverMenu($title, $method, $op, $icon = "fa-image", $color = '#d9534f')
    {
        global $_GPC, $_W;
        $cur_op = $_GPC['op'];
        $color = ' style="color:'.$color.';" ';
        return array('title' => $title, 'url' => $op != $cur_op ? $this->createWebUrl($method, array('op' => $op)) : '',
            'active' => $op == $cur_op ? ' active' : '',
            'append' => array(
                'title' => '<i class="fa fa-angle-right"></i>',
            )
        );
    }

    function createMainMenu($title, $do, $method, $icon = "fa-image", $color = '')
    {
        $color = ' style="color:'.$color.';" ';

        return array('title' => $title, 'url' => $do != $method ? $this->createWebUrl($do, array('dos' => $method)) : '',
            'active' => ($_GET['dos'] == $method) ? ' active' : '',
            'append' => array(
                'title' => '<i '.$color.' class="fa fa-angle-right"></i>',
            )
        );
    }
 	function createMainMenu_($title, $do, $method, $icon = "fa-image", $color = '')
    {
        $color = ' style="color:'.$color.';" ';

        return array('title' => $title, 'url' => $do != $method ? $this->createWebUrl($do, array('op' => $method)) : '',
            'active' => ($_GET['op'] == $method) ? ' active' : '',
            'append' => array(
                'title' => '<i '.$color.' class="fa fa-angle-right"></i>',
            )
        );
    }
    function createSubMenu($title, $do, $method, $icon = "fa-image", $color = '#d9534f', $city)
    {
        $color = ' style="color:'.$color.';" ';
        $url = $this->createWebUrl2($method, array('op' => 'display', 'city' => $city));
        if ($method == 'stores2') {
            $url = $this->createWebUrl2('stores2', array('op' => 'post', 'id' => $storeid, 'city' =>$city));
        }



        return array('title' => $title, 'url' => $do != $method ? $url : '',
            'active' => $do == $method ? ' active' : '',
            'append' => array(
                'title' => '<i class="fa '.$icon.'"></i>',
                )
            );
    }

    public function getStoreById($id)
    {
        $store = pdo_fetch("SELECT * FROM " . tablename('wpdc_store') . " WHERE id=:id LIMIT 1", array(':id' => $id));
        return $store;
    }


    public function set_tabbar($action, $storeid)
    {
        $actions_titles = $this->actions_titles;
        $html = '<ul class="nav nav-tabs">';
        foreach ($actions_titles as $key => $value) {
            if ($key == 'stores') {
                $url = $this->createWebUrl('stores', array('op' => 'post', 'id' => $storeid));
            } else {
                $url = $this->createWebUrl($key, array('op' => 'display', 'storeid' => $storeid));
            }

            $html .= '<li class="' . ($key == $action ? 'active' : '') . '"><a href="' . $url . '">' . $value . '</a></li>';
        }
        $html .= '</ul>';
        return $html;
    }

    public   function getSon($pid ,$arr){
        $newarr=array();
        foreach ($arr as $key => $value) {
            if($pid==$value['type_id']){
                $newarr[]=$value; 
               // continue;                     
            }      
        }
        return $newarr;
        
    }

     public   function getSon2($pid ,$arr){
        $newarr=array();
        foreach ($arr as $key => $value) {
            if($pid==$value['type2_id']){
                $newarr[]=$value; 
               // continue;                     
            }      
        }
        return $newarr;
        
    }


    







}