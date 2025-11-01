<?php
//升级数据表
pdo_query("CREATE TABLE IF NOT EXISTS `ims_ss48_match_activity` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) DEFAULT NULL,
  `starttime` int(10) DEFAULT NULL,
  `endtime` int(10) DEFAULT NULL,
  `cover_img` varchar(500) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `price` decimal(9,2) DEFAULT NULL,
  `vip_price` decimal(9,2) DEFAULT NULL,
  `address` varchar(100) DEFAULT NULL,
  `content` text,
  `nums` int(10) DEFAULT '0' COMMENT '报名人数',
  `act_nums` int(10) DEFAULT '0' COMMENT '限制人数',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;

");

if(!pdo_fieldexists('ss48_match_activity','id')) {pdo_query("ALTER TABLE ".tablename('ss48_match_activity')." ADD 
  `id` int(10) NOT NULL AUTO_INCREMENT");}
if(!pdo_fieldexists('ss48_match_activity','uniacid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_activity')." ADD   `uniacid` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_activity','starttime')) {pdo_query("ALTER TABLE ".tablename('ss48_match_activity')." ADD   `starttime` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_activity','endtime')) {pdo_query("ALTER TABLE ".tablename('ss48_match_activity')." ADD   `endtime` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_activity','cover_img')) {pdo_query("ALTER TABLE ".tablename('ss48_match_activity')." ADD   `cover_img` varchar(500) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_activity','title')) {pdo_query("ALTER TABLE ".tablename('ss48_match_activity')." ADD   `title` varchar(100) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_activity','price')) {pdo_query("ALTER TABLE ".tablename('ss48_match_activity')." ADD   `price` decimal(9,2) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_activity','vip_price')) {pdo_query("ALTER TABLE ".tablename('ss48_match_activity')." ADD   `vip_price` decimal(9,2) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_activity','address')) {pdo_query("ALTER TABLE ".tablename('ss48_match_activity')." ADD   `address` varchar(100) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_activity','content')) {pdo_query("ALTER TABLE ".tablename('ss48_match_activity')." ADD   `content` text");}
if(!pdo_fieldexists('ss48_match_activity','nums')) {pdo_query("ALTER TABLE ".tablename('ss48_match_activity')." ADD   `nums` int(10) DEFAULT '0' COMMENT '报名人数'");}
if(!pdo_fieldexists('ss48_match_activity','act_nums')) {pdo_query("ALTER TABLE ".tablename('ss48_match_activity')." ADD   `act_nums` int(10) DEFAULT '0' COMMENT '限制人数'");}
pdo_query("CREATE TABLE IF NOT EXISTS `ims_ss48_match_activity_user` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uid` int(10) DEFAULT NULL,
  `aid` int(10) DEFAULT NULL,
  `addtime` int(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

");

if(!pdo_fieldexists('ss48_match_activity_user','id')) {pdo_query("ALTER TABLE ".tablename('ss48_match_activity_user')." ADD 
  `id` int(10) NOT NULL AUTO_INCREMENT");}
if(!pdo_fieldexists('ss48_match_activity_user','uid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_activity_user')." ADD   `uid` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_activity_user','aid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_activity_user')." ADD   `aid` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_activity_user','addtime')) {pdo_query("ALTER TABLE ".tablename('ss48_match_activity_user')." ADD   `addtime` int(10) DEFAULT NULL");}
pdo_query("CREATE TABLE IF NOT EXISTS `ims_ss48_match_addr` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `aname` varchar(100) DEFAULT NULL,
  `uniacid` int(10) DEFAULT NULL,
  `pid` int(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

");

if(!pdo_fieldexists('ss48_match_addr','id')) {pdo_query("ALTER TABLE ".tablename('ss48_match_addr')." ADD 
  `id` int(10) NOT NULL AUTO_INCREMENT");}
if(!pdo_fieldexists('ss48_match_addr','aname')) {pdo_query("ALTER TABLE ".tablename('ss48_match_addr')." ADD   `aname` varchar(100) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_addr','uniacid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_addr')." ADD   `uniacid` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_addr','pid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_addr')." ADD   `pid` int(10) DEFAULT NULL");}
pdo_query("CREATE TABLE IF NOT EXISTS `ims_ss48_match_adv` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) DEFAULT NULL,
  `pid` int(10) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `code` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

");

if(!pdo_fieldexists('ss48_match_adv','id')) {pdo_query("ALTER TABLE ".tablename('ss48_match_adv')." ADD 
  `id` int(10) NOT NULL AUTO_INCREMENT");}
if(!pdo_fieldexists('ss48_match_adv','uniacid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_adv')." ADD   `uniacid` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_adv','pid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_adv')." ADD   `pid` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_adv','title')) {pdo_query("ALTER TABLE ".tablename('ss48_match_adv')." ADD   `title` varchar(100) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_adv','code')) {pdo_query("ALTER TABLE ".tablename('ss48_match_adv')." ADD   `code` varchar(100) DEFAULT NULL");}
pdo_query("CREATE TABLE IF NOT EXISTS `ims_ss48_match_focus` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) DEFAULT NULL,
  `img` varchar(300) DEFAULT NULL,
  `appid` varchar(300) DEFAULT NULL,
  `path` varchar(300) DEFAULT NULL,
  `stype` char(1) DEFAULT NULL,
  `tid` char(1) DEFAULT NULL,
  `displayorder` int(10) DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;

");

if(!pdo_fieldexists('ss48_match_focus','id')) {pdo_query("ALTER TABLE ".tablename('ss48_match_focus')." ADD 
  `id` int(10) NOT NULL AUTO_INCREMENT");}
if(!pdo_fieldexists('ss48_match_focus','uniacid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_focus')." ADD   `uniacid` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_focus','img')) {pdo_query("ALTER TABLE ".tablename('ss48_match_focus')." ADD   `img` varchar(300) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_focus','appid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_focus')." ADD   `appid` varchar(300) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_focus','path')) {pdo_query("ALTER TABLE ".tablename('ss48_match_focus')." ADD   `path` varchar(300) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_focus','stype')) {pdo_query("ALTER TABLE ".tablename('ss48_match_focus')." ADD   `stype` char(1) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_focus','tid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_focus')." ADD   `tid` char(1) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_focus','displayorder')) {pdo_query("ALTER TABLE ".tablename('ss48_match_focus')." ADD   `displayorder` int(10) DEFAULT '0'");}
pdo_query("CREATE TABLE IF NOT EXISTS `ims_ss48_match_gift` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) DEFAULT NULL,
  `giftName` varchar(100) DEFAULT '',
  `giftIcon` varchar(100) DEFAULT '',
  `price` int(10) DEFAULT NULL COMMENT '金币个数',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;

");

if(!pdo_fieldexists('ss48_match_gift','id')) {pdo_query("ALTER TABLE ".tablename('ss48_match_gift')." ADD 
  `id` int(10) NOT NULL AUTO_INCREMENT");}
if(!pdo_fieldexists('ss48_match_gift','uniacid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_gift')." ADD   `uniacid` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_gift','giftName')) {pdo_query("ALTER TABLE ".tablename('ss48_match_gift')." ADD   `giftName` varchar(100) DEFAULT ''");}
if(!pdo_fieldexists('ss48_match_gift','giftIcon')) {pdo_query("ALTER TABLE ".tablename('ss48_match_gift')." ADD   `giftIcon` varchar(100) DEFAULT ''");}
if(!pdo_fieldexists('ss48_match_gift','price')) {pdo_query("ALTER TABLE ".tablename('ss48_match_gift')." ADD   `price` int(10) DEFAULT NULL COMMENT '金币个数'");}
pdo_query("CREATE TABLE IF NOT EXISTS `ims_ss48_match_msg` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `addtime` int(10) DEFAULT NULL,
  `c_uid` int(10) DEFAULT NULL COMMENT '发送方',
  `t_uid` int(10) DEFAULT NULL COMMENT '接受方',
  `msg` text,
  `cid` int(10) DEFAULT NULL COMMENT '名片id',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;

");

if(!pdo_fieldexists('ss48_match_msg','id')) {pdo_query("ALTER TABLE ".tablename('ss48_match_msg')." ADD 
  `id` int(10) NOT NULL AUTO_INCREMENT");}
if(!pdo_fieldexists('ss48_match_msg','addtime')) {pdo_query("ALTER TABLE ".tablename('ss48_match_msg')." ADD   `addtime` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_msg','c_uid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_msg')." ADD   `c_uid` int(10) DEFAULT NULL COMMENT '发送方'");}
if(!pdo_fieldexists('ss48_match_msg','t_uid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_msg')." ADD   `t_uid` int(10) DEFAULT NULL COMMENT '接受方'");}
if(!pdo_fieldexists('ss48_match_msg','msg')) {pdo_query("ALTER TABLE ".tablename('ss48_match_msg')." ADD   `msg` text");}
if(!pdo_fieldexists('ss48_match_msg','cid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_msg')." ADD   `cid` int(10) DEFAULT NULL COMMENT '名片id'");}
pdo_query("CREATE TABLE IF NOT EXISTS `ims_ss48_match_quanzi` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) DEFAULT NULL,
  `addtime` int(10) DEFAULT NULL,
  `pid` int(10) DEFAULT '0',
  `uid` int(10) DEFAULT NULL,
  `content` varchar(500) DEFAULT NULL,
  `imgs` text,
  `view` int(10) DEFAULT '0',
  `comment` int(10) DEFAULT '0',
  `zan` int(10) DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8;

");

if(!pdo_fieldexists('ss48_match_quanzi','id')) {pdo_query("ALTER TABLE ".tablename('ss48_match_quanzi')." ADD 
  `id` int(10) NOT NULL AUTO_INCREMENT");}
if(!pdo_fieldexists('ss48_match_quanzi','uniacid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_quanzi')." ADD   `uniacid` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_quanzi','addtime')) {pdo_query("ALTER TABLE ".tablename('ss48_match_quanzi')." ADD   `addtime` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_quanzi','pid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_quanzi')." ADD   `pid` int(10) DEFAULT '0'");}
if(!pdo_fieldexists('ss48_match_quanzi','uid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_quanzi')." ADD   `uid` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_quanzi','content')) {pdo_query("ALTER TABLE ".tablename('ss48_match_quanzi')." ADD   `content` varchar(500) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_quanzi','imgs')) {pdo_query("ALTER TABLE ".tablename('ss48_match_quanzi')." ADD   `imgs` text");}
if(!pdo_fieldexists('ss48_match_quanzi','view')) {pdo_query("ALTER TABLE ".tablename('ss48_match_quanzi')." ADD   `view` int(10) DEFAULT '0'");}
if(!pdo_fieldexists('ss48_match_quanzi','comment')) {pdo_query("ALTER TABLE ".tablename('ss48_match_quanzi')." ADD   `comment` int(10) DEFAULT '0'");}
if(!pdo_fieldexists('ss48_match_quanzi','zan')) {pdo_query("ALTER TABLE ".tablename('ss48_match_quanzi')." ADD   `zan` int(10) DEFAULT '0'");}
pdo_query("CREATE TABLE IF NOT EXISTS `ims_ss48_match_quanzi_zan` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `qid` int(10) DEFAULT NULL,
  `uid` int(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;

");

if(!pdo_fieldexists('ss48_match_quanzi_zan','id')) {pdo_query("ALTER TABLE ".tablename('ss48_match_quanzi_zan')." ADD 
  `id` int(10) NOT NULL AUTO_INCREMENT");}
if(!pdo_fieldexists('ss48_match_quanzi_zan','qid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_quanzi_zan')." ADD   `qid` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_quanzi_zan','uid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_quanzi_zan')." ADD   `uid` int(10) DEFAULT NULL");}
pdo_query("CREATE TABLE IF NOT EXISTS `ims_ss48_match_setup` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) DEFAULT NULL,
  `sharetitle` varchar(100) DEFAULT '' COMMENT '分享标题',
  `sharelogo` varchar(500) DEFAULT '' COMMENT '分享logo',
  `sharedesc` varchar(200) DEFAULT '' COMMENT '分享描述',
  `sitename` varchar(100) DEFAULT '' COMMENT '公司名称',
  `cop` varchar(100) DEFAULT '' COMMENT '版权设置',
  `color` varchar(100) DEFAULT NULL COMMENT '颜色',
  `tid1` varchar(300) DEFAULT NULL COMMENT '群发模板1',
  `about` text COMMENT '协议说明',
  `sname` varchar(100) DEFAULT NULL COMMENT '系统名称',
  `tel` varchar(100) DEFAULT NULL COMMENT '咨询热线',
  `wx_service` varchar(199) DEFAULT NULL COMMENT '微信客服',
  `url1` varchar(500) DEFAULT NULL COMMENT '官方网站',
  `pian` varchar(500) DEFAULT NULL,
  `wx_account` varchar(500) DEFAULT NULL COMMENT '公众号',
  `wxapp_code` varchar(500) DEFAULT NULL,
  `content` text COMMENT '公司信息',
  `pcontent` text,
  `mchid` varchar(500) DEFAULT NULL,
  `wxkey` varchar(500) DEFAULT NULL,
  `mch_appid` varchar(500) DEFAULT NULL,
  `prov` varchar(500) DEFAULT NULL,
  `citys` varchar(500) DEFAULT NULL,
  `jinbi` varchar(10) DEFAULT '0' COMMENT '1元等于多少金币',
  `wechatNum` varchar(100) DEFAULT NULL COMMENT '红娘微信号',
  `fidass` text COMMENT '发现广告栏提示',
  `zhuyishix` text COMMENT '认证注意事项',
  `zhaopian` text COMMENT '认证照片要求',
  `yaoshi` varchar(10) DEFAULT '0' COMMENT '1元等于多少钥匙',
  `viewlink` varchar(10) DEFAULT '0' COMMENT '查看联系方式需要多少把钥匙',
  `chongzhi1` varchar(500) DEFAULT NULL,
  `chongzhi2` varchar(500) DEFAULT NULL,
  `gzh` varchar(500) DEFAULT NULL,
  `startimg` varchar(500) DEFAULT NULL,
  `bg1` varchar(500) DEFAULT '',
  `tid3` varchar(500) DEFAULT '',
  `xinyang` varchar(500) DEFAULT '',
  `keyw` varchar(500) DEFAULT '',
  `sexs` char(1) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;

");

if(!pdo_fieldexists('ss48_match_setup','id')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD 
  `id` int(10) NOT NULL AUTO_INCREMENT");}
if(!pdo_fieldexists('ss48_match_setup','uniacid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `uniacid` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_setup','sharetitle')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `sharetitle` varchar(100) DEFAULT '' COMMENT '分享标题'");}
if(!pdo_fieldexists('ss48_match_setup','sharelogo')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `sharelogo` varchar(500) DEFAULT '' COMMENT '分享logo'");}
if(!pdo_fieldexists('ss48_match_setup','sharedesc')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `sharedesc` varchar(200) DEFAULT '' COMMENT '分享描述'");}
if(!pdo_fieldexists('ss48_match_setup','sitename')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `sitename` varchar(100) DEFAULT '' COMMENT '公司名称'");}
if(!pdo_fieldexists('ss48_match_setup','cop')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `cop` varchar(100) DEFAULT '' COMMENT '版权设置'");}
if(!pdo_fieldexists('ss48_match_setup','color')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `color` varchar(100) DEFAULT NULL COMMENT '颜色'");}
if(!pdo_fieldexists('ss48_match_setup','tid1')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `tid1` varchar(300) DEFAULT NULL COMMENT '群发模板1'");}
if(!pdo_fieldexists('ss48_match_setup','about')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `about` text COMMENT '协议说明'");}
if(!pdo_fieldexists('ss48_match_setup','sname')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `sname` varchar(100) DEFAULT NULL COMMENT '系统名称'");}
if(!pdo_fieldexists('ss48_match_setup','tel')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `tel` varchar(100) DEFAULT NULL COMMENT '咨询热线'");}
if(!pdo_fieldexists('ss48_match_setup','wx_service')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `wx_service` varchar(199) DEFAULT NULL COMMENT '微信客服'");}
if(!pdo_fieldexists('ss48_match_setup','url1')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `url1` varchar(500) DEFAULT NULL COMMENT '官方网站'");}
if(!pdo_fieldexists('ss48_match_setup','pian')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `pian` varchar(500) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_setup','wx_account')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `wx_account` varchar(500) DEFAULT NULL COMMENT '公众号'");}
if(!pdo_fieldexists('ss48_match_setup','wxapp_code')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `wxapp_code` varchar(500) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_setup','content')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `content` text COMMENT '公司信息'");}
if(!pdo_fieldexists('ss48_match_setup','pcontent')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `pcontent` text");}
if(!pdo_fieldexists('ss48_match_setup','mchid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `mchid` varchar(500) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_setup','wxkey')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `wxkey` varchar(500) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_setup','mch_appid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `mch_appid` varchar(500) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_setup','prov')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `prov` varchar(500) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_setup','citys')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `citys` varchar(500) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_setup','jinbi')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `jinbi` varchar(10) DEFAULT '0' COMMENT '1元等于多少金币'");}
if(!pdo_fieldexists('ss48_match_setup','wechatNum')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `wechatNum` varchar(100) DEFAULT NULL COMMENT '红娘微信号'");}
if(!pdo_fieldexists('ss48_match_setup','fidass')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `fidass` text COMMENT '发现广告栏提示'");}
if(!pdo_fieldexists('ss48_match_setup','zhuyishix')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `zhuyishix` text COMMENT '认证注意事项'");}
if(!pdo_fieldexists('ss48_match_setup','zhaopian')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `zhaopian` text COMMENT '认证照片要求'");}
if(!pdo_fieldexists('ss48_match_setup','yaoshi')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `yaoshi` varchar(10) DEFAULT '0' COMMENT '1元等于多少钥匙'");}
if(!pdo_fieldexists('ss48_match_setup','viewlink')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `viewlink` varchar(10) DEFAULT '0' COMMENT '查看联系方式需要多少把钥匙'");}
if(!pdo_fieldexists('ss48_match_setup','chongzhi1')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `chongzhi1` varchar(500) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_setup','chongzhi2')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `chongzhi2` varchar(500) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_setup','gzh')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `gzh` varchar(500) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_setup','startimg')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `startimg` varchar(500) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_setup','bg1')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `bg1` varchar(500) DEFAULT ''");}
if(!pdo_fieldexists('ss48_match_setup','tid3')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `tid3` varchar(500) DEFAULT ''");}
if(!pdo_fieldexists('ss48_match_setup','xinyang')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `xinyang` varchar(500) DEFAULT ''");}
if(!pdo_fieldexists('ss48_match_setup','keyw')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `keyw` varchar(500) DEFAULT ''");}
if(!pdo_fieldexists('ss48_match_setup','sexs')) {pdo_query("ALTER TABLE ".tablename('ss48_match_setup')." ADD   `sexs` char(1) DEFAULT '1'");}
pdo_query("CREATE TABLE IF NOT EXISTS `ims_ss48_match_user` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `openid` varchar(200) DEFAULT NULL,
  `avatar` varchar(300) DEFAULT NULL,
  `nickname` varchar(100) DEFAULT NULL COMMENT '用户名',
  `uniacid` int(10) DEFAULT NULL COMMENT 'uniacid',
  `addtime` int(10) DEFAULT NULL,
  `gender` int(1) DEFAULT NULL,
  `uname` varchar(100) DEFAULT '' COMMENT '真实姓名',
  `mobile` varchar(100) DEFAULT '' COMMENT '电话号码',
  `address` varchar(100) DEFAULT '' COMMENT '地址',
  `formId` varchar(100) DEFAULT '',
  `lasttime` int(10) DEFAULT '0' COMMENT '更新formid 的最后时间',
  `price` decimal(9,2) DEFAULT '0.00' COMMENT '余额',
  `pid` int(10) DEFAULT NULL COMMENT '推荐用户id',
  `mbind` char(1) DEFAULT '0' COMMENT '是否 绑定手机号码 1 绑定',
  `isauth` char(1) DEFAULT '0' COMMENT '0 未认证 1 已提交 2 已认证',
  `birth` varchar(100) DEFAULT '' COMMENT '年龄',
  `heightString` varchar(100) DEFAULT '' COMMENT '身高',
  `salaryString` varchar(100) DEFAULT '' COMMENT '收入',
  `educationString` varchar(100) DEFAULT '' COMMENT '学历',
  `workCityString` varchar(100) DEFAULT '' COMMENT '工作地',
  `marriageString` varchar(100) DEFAULT '' COMMENT '婚姻状况',
  `childrenString` varchar(100) DEFAULT '' COMMENT '有没有小孩',
  `occupationString` varchar(100) DEFAULT '' COMMENT '职业',
  `wantChildrenString` varchar(100) DEFAULT '' COMMENT '是否想要小孩',
  `vehicleString` varchar(100) DEFAULT '' COMMENT '买车情况',
  `houseString` varchar(100) DEFAULT '' COMMENT '买房情况',
  `wechat` varchar(100) DEFAULT '' COMMENT '微信号',
  `qq` varchar(100) DEFAULT '' COMMENT 'qq',
  `objectIsSmokingString` varchar(100) DEFAULT '' COMMENT '是否吸烟',
  `objectIsDrinkingString` varchar(100) DEFAULT '' COMMENT '是否喝酒',
  `xingtag` text COMMENT '兴趣标签',
  `xingname` text COMMENT '兴趣名字',
  `meili` int(10) DEFAULT '0' COMMENT '魅力',
  `view` int(10) DEFAULT '0' COMMENT '人气',
  `height` int(10) DEFAULT '0' COMMENT '身高 不带单位',
  `year` int(10) DEFAULT '0' COMMENT '年龄',
  `photolist` text COMMENT '相册',
  `introduce` varchar(300) DEFAULT NULL COMMENT '简介',
  `vip` char(1) DEFAULT '0' COMMENT '是否 vip  1 是  0 不是',
  `zxhy` char(1) DEFAULT '0' COMMENT '高级 会员',
  `xjhy` char(1) DEFAULT '0' COMMENT '认证会员',
  `isinfo` char(1) DEFAULT '0' COMMENT '是否公开信息 1 公开',
  `voice_path` varchar(500) DEFAULT '' COMMENT '语言介绍详情',
  `voice_times` varchar(500) DEFAULT '' COMMENT '语言介绍时长',
  `viptime` int(10) DEFAULT '0' COMMENT 'vip时间',
  `isviewvip` char(1) DEFAULT '0' COMMENT '是否vip用户查看 1 是',
  `percent` int(10) DEFAULT '0' COMMENT '总共钥匙消费',
  `imkey` int(10) DEFAULT '0' COMMENT '剩余钥匙',
  `thisday` date DEFAULT NULL COMMENT '今日是否配对',
  `jbnums` int(10) DEFAULT '0' COMMENT '金币数',
  `cert` varchar(100) DEFAULT '' COMMENT '身份证号',
  `verify_photo` varchar(500) DEFAULT '' COMMENT '认证照片',
  `fail_reason` varchar(100) DEFAULT '' COMMENT '认证失败原因',
  `is_closewxmsg` char(1) DEFAULT '1' COMMENT '是否接收联系方式 1 是  0 不是',
  `lat` varchar(100) DEFAULT '',
  `lng` varchar(100) DEFAULT '',
  `xinyang` varchar(100) DEFAULT '',
  `video_path` varchar(100) DEFAULT '',
  `zhibo` varchar(100) DEFAULT '',
  `isdisplay` char(1) DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8;

");

if(!pdo_fieldexists('ss48_match_user','id')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD 
  `id` int(10) NOT NULL AUTO_INCREMENT");}
if(!pdo_fieldexists('ss48_match_user','openid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `openid` varchar(200) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_user','avatar')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `avatar` varchar(300) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_user','nickname')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `nickname` varchar(100) DEFAULT NULL COMMENT '用户名'");}
if(!pdo_fieldexists('ss48_match_user','uniacid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `uniacid` int(10) DEFAULT NULL COMMENT 'uniacid'");}
if(!pdo_fieldexists('ss48_match_user','addtime')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `addtime` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_user','gender')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `gender` int(1) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_user','uname')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `uname` varchar(100) DEFAULT '' COMMENT '真实姓名'");}
if(!pdo_fieldexists('ss48_match_user','mobile')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `mobile` varchar(100) DEFAULT '' COMMENT '电话号码'");}
if(!pdo_fieldexists('ss48_match_user','address')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `address` varchar(100) DEFAULT '' COMMENT '地址'");}
if(!pdo_fieldexists('ss48_match_user','formId')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `formId` varchar(100) DEFAULT ''");}
if(!pdo_fieldexists('ss48_match_user','lasttime')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `lasttime` int(10) DEFAULT '0' COMMENT '更新formid 的最后时间'");}
if(!pdo_fieldexists('ss48_match_user','price')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `price` decimal(9,2) DEFAULT '0.00' COMMENT '余额'");}
if(!pdo_fieldexists('ss48_match_user','pid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `pid` int(10) DEFAULT NULL COMMENT '推荐用户id'");}
if(!pdo_fieldexists('ss48_match_user','mbind')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `mbind` char(1) DEFAULT '0' COMMENT '是否 绑定手机号码 1 绑定'");}
if(!pdo_fieldexists('ss48_match_user','isauth')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `isauth` char(1) DEFAULT '0' COMMENT '0 未认证 1 已提交 2 已认证'");}
if(!pdo_fieldexists('ss48_match_user','birth')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `birth` varchar(100) DEFAULT '' COMMENT '年龄'");}
if(!pdo_fieldexists('ss48_match_user','heightString')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `heightString` varchar(100) DEFAULT '' COMMENT '身高'");}
if(!pdo_fieldexists('ss48_match_user','salaryString')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `salaryString` varchar(100) DEFAULT '' COMMENT '收入'");}
if(!pdo_fieldexists('ss48_match_user','educationString')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `educationString` varchar(100) DEFAULT '' COMMENT '学历'");}
if(!pdo_fieldexists('ss48_match_user','workCityString')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `workCityString` varchar(100) DEFAULT '' COMMENT '工作地'");}
if(!pdo_fieldexists('ss48_match_user','marriageString')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `marriageString` varchar(100) DEFAULT '' COMMENT '婚姻状况'");}
if(!pdo_fieldexists('ss48_match_user','childrenString')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `childrenString` varchar(100) DEFAULT '' COMMENT '有没有小孩'");}
if(!pdo_fieldexists('ss48_match_user','occupationString')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `occupationString` varchar(100) DEFAULT '' COMMENT '职业'");}
if(!pdo_fieldexists('ss48_match_user','wantChildrenString')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `wantChildrenString` varchar(100) DEFAULT '' COMMENT '是否想要小孩'");}
if(!pdo_fieldexists('ss48_match_user','vehicleString')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `vehicleString` varchar(100) DEFAULT '' COMMENT '买车情况'");}
if(!pdo_fieldexists('ss48_match_user','houseString')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `houseString` varchar(100) DEFAULT '' COMMENT '买房情况'");}
if(!pdo_fieldexists('ss48_match_user','wechat')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `wechat` varchar(100) DEFAULT '' COMMENT '微信号'");}
if(!pdo_fieldexists('ss48_match_user','qq')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `qq` varchar(100) DEFAULT '' COMMENT 'qq'");}
if(!pdo_fieldexists('ss48_match_user','objectIsSmokingString')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `objectIsSmokingString` varchar(100) DEFAULT '' COMMENT '是否吸烟'");}
if(!pdo_fieldexists('ss48_match_user','objectIsDrinkingString')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `objectIsDrinkingString` varchar(100) DEFAULT '' COMMENT '是否喝酒'");}
if(!pdo_fieldexists('ss48_match_user','xingtag')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `xingtag` text COMMENT '兴趣标签'");}
if(!pdo_fieldexists('ss48_match_user','xingname')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `xingname` text COMMENT '兴趣名字'");}
if(!pdo_fieldexists('ss48_match_user','meili')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `meili` int(10) DEFAULT '0' COMMENT '魅力'");}
if(!pdo_fieldexists('ss48_match_user','view')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `view` int(10) DEFAULT '0' COMMENT '人气'");}
if(!pdo_fieldexists('ss48_match_user','height')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `height` int(10) DEFAULT '0' COMMENT '身高 不带单位'");}
if(!pdo_fieldexists('ss48_match_user','year')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `year` int(10) DEFAULT '0' COMMENT '年龄'");}
if(!pdo_fieldexists('ss48_match_user','photolist')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `photolist` text COMMENT '相册'");}
if(!pdo_fieldexists('ss48_match_user','introduce')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `introduce` varchar(300) DEFAULT NULL COMMENT '简介'");}
if(!pdo_fieldexists('ss48_match_user','vip')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `vip` char(1) DEFAULT '0' COMMENT '是否 vip  1 是  0 不是'");}
if(!pdo_fieldexists('ss48_match_user','zxhy')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `zxhy` char(1) DEFAULT '0' COMMENT '高级 会员'");}
if(!pdo_fieldexists('ss48_match_user','xjhy')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `xjhy` char(1) DEFAULT '0' COMMENT '认证会员'");}
if(!pdo_fieldexists('ss48_match_user','isinfo')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `isinfo` char(1) DEFAULT '0' COMMENT '是否公开信息 1 公开'");}
if(!pdo_fieldexists('ss48_match_user','voice_path')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `voice_path` varchar(500) DEFAULT '' COMMENT '语言介绍详情'");}
if(!pdo_fieldexists('ss48_match_user','voice_times')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `voice_times` varchar(500) DEFAULT '' COMMENT '语言介绍时长'");}
if(!pdo_fieldexists('ss48_match_user','viptime')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `viptime` int(10) DEFAULT '0' COMMENT 'vip时间'");}
if(!pdo_fieldexists('ss48_match_user','isviewvip')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `isviewvip` char(1) DEFAULT '0' COMMENT '是否vip用户查看 1 是'");}
if(!pdo_fieldexists('ss48_match_user','percent')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `percent` int(10) DEFAULT '0' COMMENT '总共钥匙消费'");}
if(!pdo_fieldexists('ss48_match_user','imkey')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `imkey` int(10) DEFAULT '0' COMMENT '剩余钥匙'");}
if(!pdo_fieldexists('ss48_match_user','thisday')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `thisday` date DEFAULT NULL COMMENT '今日是否配对'");}
if(!pdo_fieldexists('ss48_match_user','jbnums')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `jbnums` int(10) DEFAULT '0' COMMENT '金币数'");}
if(!pdo_fieldexists('ss48_match_user','cert')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `cert` varchar(100) DEFAULT '' COMMENT '身份证号'");}
if(!pdo_fieldexists('ss48_match_user','verify_photo')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `verify_photo` varchar(500) DEFAULT '' COMMENT '认证照片'");}
if(!pdo_fieldexists('ss48_match_user','fail_reason')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `fail_reason` varchar(100) DEFAULT '' COMMENT '认证失败原因'");}
if(!pdo_fieldexists('ss48_match_user','is_closewxmsg')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `is_closewxmsg` char(1) DEFAULT '1' COMMENT '是否接收联系方式 1 是  0 不是'");}
if(!pdo_fieldexists('ss48_match_user','lat')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `lat` varchar(100) DEFAULT ''");}
if(!pdo_fieldexists('ss48_match_user','lng')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `lng` varchar(100) DEFAULT ''");}
if(!pdo_fieldexists('ss48_match_user','xinyang')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `xinyang` varchar(100) DEFAULT ''");}
if(!pdo_fieldexists('ss48_match_user','video_path')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `video_path` varchar(100) DEFAULT ''");}
if(!pdo_fieldexists('ss48_match_user','zhibo')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `zhibo` varchar(100) DEFAULT ''");}
if(!pdo_fieldexists('ss48_match_user','isdisplay')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user')." ADD   `isdisplay` char(1) DEFAULT '0'");}
pdo_query("CREATE TABLE IF NOT EXISTS `ims_ss48_match_user_follwer` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uid` int(10) DEFAULT NULL COMMENT '主uid',
  `muid` int(10) DEFAULT NULL COMMENT '关注uid',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;

");

if(!pdo_fieldexists('ss48_match_user_follwer','id')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user_follwer')." ADD 
  `id` int(10) NOT NULL AUTO_INCREMENT");}
if(!pdo_fieldexists('ss48_match_user_follwer','uid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user_follwer')." ADD   `uid` int(10) DEFAULT NULL COMMENT '主uid'");}
if(!pdo_fieldexists('ss48_match_user_follwer','muid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user_follwer')." ADD   `muid` int(10) DEFAULT NULL COMMENT '关注uid'");}
pdo_query("CREATE TABLE IF NOT EXISTS `ims_ss48_match_user_gift` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `nums` int(10) DEFAULT NULL,
  `gid` int(10) DEFAULT NULL,
  `uid` int(10) DEFAULT NULL,
  `muid` int(10) DEFAULT NULL,
  `addtime` int(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;

");

if(!pdo_fieldexists('ss48_match_user_gift','id')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user_gift')." ADD 
  `id` int(10) NOT NULL AUTO_INCREMENT");}
if(!pdo_fieldexists('ss48_match_user_gift','nums')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user_gift')." ADD   `nums` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_user_gift','gid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user_gift')." ADD   `gid` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_user_gift','uid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user_gift')." ADD   `uid` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_user_gift','muid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user_gift')." ADD   `muid` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_user_gift','addtime')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user_gift')." ADD   `addtime` int(10) DEFAULT NULL");}
pdo_query("CREATE TABLE IF NOT EXISTS `ims_ss48_match_user_price_log` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uid` int(10) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT '0.00',
  `addtime` int(10) DEFAULT NULL,
  `mark` text,
  `sp` char(1) DEFAULT '' COMMENT '正负标识 - +',
  `stype` char(1) DEFAULT '0' COMMENT '1 充值 2 提现 3 结算  0 全不',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8;

");

if(!pdo_fieldexists('ss48_match_user_price_log','id')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user_price_log')." ADD 
  `id` int(10) NOT NULL AUTO_INCREMENT");}
if(!pdo_fieldexists('ss48_match_user_price_log','uid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user_price_log')." ADD   `uid` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_user_price_log','price')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user_price_log')." ADD   `price` decimal(10,2) DEFAULT '0.00'");}
if(!pdo_fieldexists('ss48_match_user_price_log','addtime')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user_price_log')." ADD   `addtime` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_user_price_log','mark')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user_price_log')." ADD   `mark` text");}
if(!pdo_fieldexists('ss48_match_user_price_log','sp')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user_price_log')." ADD   `sp` char(1) DEFAULT '' COMMENT '正负标识 - +'");}
if(!pdo_fieldexists('ss48_match_user_price_log','stype')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user_price_log')." ADD   `stype` char(1) DEFAULT '0' COMMENT '1 充值 2 提现 3 结算  0 全不'");}
pdo_query("CREATE TABLE IF NOT EXISTS `ims_ss48_match_user_view` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uid` int(10) DEFAULT NULL,
  `muid` int(10) DEFAULT NULL,
  `viewNum` int(10) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

");

if(!pdo_fieldexists('ss48_match_user_view','id')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user_view')." ADD 
  `id` int(10) NOT NULL AUTO_INCREMENT");}
if(!pdo_fieldexists('ss48_match_user_view','uid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user_view')." ADD   `uid` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_user_view','muid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user_view')." ADD   `muid` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_user_view','viewNum')) {pdo_query("ALTER TABLE ".tablename('ss48_match_user_view')." ADD   `viewNum` int(10) DEFAULT '1'");}
pdo_query("CREATE TABLE IF NOT EXISTS `ims_ss48_match_view_pay` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) DEFAULT NULL,
  `uid` int(10) DEFAULT NULL,
  `muid` int(10) DEFAULT NULL,
  `yaoshi` int(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;

");

if(!pdo_fieldexists('ss48_match_view_pay','id')) {pdo_query("ALTER TABLE ".tablename('ss48_match_view_pay')." ADD 
  `id` int(10) NOT NULL AUTO_INCREMENT");}
if(!pdo_fieldexists('ss48_match_view_pay','uniacid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_view_pay')." ADD   `uniacid` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_view_pay','uid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_view_pay')." ADD   `uid` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_view_pay','muid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_view_pay')." ADD   `muid` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_view_pay','yaoshi')) {pdo_query("ALTER TABLE ".tablename('ss48_match_view_pay')." ADD   `yaoshi` int(10) DEFAULT NULL");}
pdo_query("CREATE TABLE IF NOT EXISTS `ims_ss48_match_zhuli_price_tx` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `price` decimal(9,2) DEFAULT '0.00',
  `addtime` int(10) DEFAULT NULL,
  `uid` int(10) DEFAULT NULL,
  `state` char(1) DEFAULT '1' COMMENT '1  申请中 2 已提现',
  `bao` int(10) DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

");

if(!pdo_fieldexists('ss48_match_zhuli_price_tx','id')) {pdo_query("ALTER TABLE ".tablename('ss48_match_zhuli_price_tx')." ADD 
  `id` int(10) NOT NULL AUTO_INCREMENT");}
if(!pdo_fieldexists('ss48_match_zhuli_price_tx','price')) {pdo_query("ALTER TABLE ".tablename('ss48_match_zhuli_price_tx')." ADD   `price` decimal(9,2) DEFAULT '0.00'");}
if(!pdo_fieldexists('ss48_match_zhuli_price_tx','addtime')) {pdo_query("ALTER TABLE ".tablename('ss48_match_zhuli_price_tx')." ADD   `addtime` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_zhuli_price_tx','uid')) {pdo_query("ALTER TABLE ".tablename('ss48_match_zhuli_price_tx')." ADD   `uid` int(10) DEFAULT NULL");}
if(!pdo_fieldexists('ss48_match_zhuli_price_tx','state')) {pdo_query("ALTER TABLE ".tablename('ss48_match_zhuli_price_tx')." ADD   `state` char(1) DEFAULT '1' COMMENT '1  申请中 2 已提现'");}
if(!pdo_fieldexists('ss48_match_zhuli_price_tx','bao')) {pdo_query("ALTER TABLE ".tablename('ss48_match_zhuli_price_tx')." ADD   `bao` int(10) DEFAULT '0'");}
