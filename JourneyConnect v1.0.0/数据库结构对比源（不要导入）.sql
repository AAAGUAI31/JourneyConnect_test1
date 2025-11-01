/*
Navicat MySQL Data Transfer

Source Server         : root
Source Server Version : 50553
Source Host           : localhost:3306
Source Database       : test

Target Server Type    : MYSQL
Target Server Version : 50553
File Encoding         : 65001

Date: 2019-05-07 18:13:19
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for ims_ss48_match_activity
-- ----------------------------
DROP TABLE IF EXISTS `ims_ss48_match_activity`;
CREATE TABLE `ims_ss48_match_activity` (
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

-- ----------------------------
-- Table structure for ims_ss48_match_activity_user
-- ----------------------------
DROP TABLE IF EXISTS `ims_ss48_match_activity_user`;
CREATE TABLE `ims_ss48_match_activity_user` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uid` int(10) DEFAULT NULL,
  `aid` int(10) DEFAULT NULL,
  `addtime` int(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Table structure for ims_ss48_match_addr
-- ----------------------------
DROP TABLE IF EXISTS `ims_ss48_match_addr`;
CREATE TABLE `ims_ss48_match_addr` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `aname` varchar(100) DEFAULT NULL,
  `uniacid` int(10) DEFAULT NULL,
  `pid` int(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- ----------------------------
-- Table structure for ims_ss48_match_adv
-- ----------------------------
DROP TABLE IF EXISTS `ims_ss48_match_adv`;
CREATE TABLE `ims_ss48_match_adv` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) DEFAULT NULL,
  `pid` int(10) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `code` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- ----------------------------
-- Table structure for ims_ss48_match_focus
-- ----------------------------
DROP TABLE IF EXISTS `ims_ss48_match_focus`;
CREATE TABLE `ims_ss48_match_focus` (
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

-- ----------------------------
-- Table structure for ims_ss48_match_gift
-- ----------------------------
DROP TABLE IF EXISTS `ims_ss48_match_gift`;
CREATE TABLE `ims_ss48_match_gift` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) DEFAULT NULL,
  `giftName` varchar(100) DEFAULT '',
  `giftIcon` varchar(100) DEFAULT '',
  `price` int(10) DEFAULT NULL COMMENT '金币个数',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Table structure for ims_ss48_match_msg
-- ----------------------------
DROP TABLE IF EXISTS `ims_ss48_match_msg`;
CREATE TABLE `ims_ss48_match_msg` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `addtime` int(10) DEFAULT NULL,
  `c_uid` int(10) DEFAULT NULL COMMENT '发送方',
  `t_uid` int(10) DEFAULT NULL COMMENT '接受方',
  `msg` text,
  `cid` int(10) DEFAULT NULL COMMENT '名片id',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Table structure for ims_ss48_match_quanzi
-- ----------------------------
DROP TABLE IF EXISTS `ims_ss48_match_quanzi`;
CREATE TABLE `ims_ss48_match_quanzi` (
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

-- ----------------------------
-- Table structure for ims_ss48_match_quanzi_zan
-- ----------------------------
DROP TABLE IF EXISTS `ims_ss48_match_quanzi_zan`;
CREATE TABLE `ims_ss48_match_quanzi_zan` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `qid` int(10) DEFAULT NULL,
  `uid` int(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Table structure for ims_ss48_match_setup
-- ----------------------------
DROP TABLE IF EXISTS `ims_ss48_match_setup`;
CREATE TABLE `ims_ss48_match_setup` (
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

-- ----------------------------
-- Table structure for ims_ss48_match_user
-- ----------------------------
DROP TABLE IF EXISTS `ims_ss48_match_user`;
CREATE TABLE `ims_ss48_match_user` (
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

-- ----------------------------
-- Table structure for ims_ss48_match_user_follwer
-- ----------------------------
DROP TABLE IF EXISTS `ims_ss48_match_user_follwer`;
CREATE TABLE `ims_ss48_match_user_follwer` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uid` int(10) DEFAULT NULL COMMENT '主uid',
  `muid` int(10) DEFAULT NULL COMMENT '关注uid',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Table structure for ims_ss48_match_user_gift
-- ----------------------------
DROP TABLE IF EXISTS `ims_ss48_match_user_gift`;
CREATE TABLE `ims_ss48_match_user_gift` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `nums` int(10) DEFAULT NULL,
  `gid` int(10) DEFAULT NULL,
  `uid` int(10) DEFAULT NULL,
  `muid` int(10) DEFAULT NULL,
  `addtime` int(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Table structure for ims_ss48_match_user_price_log
-- ----------------------------
DROP TABLE IF EXISTS `ims_ss48_match_user_price_log`;
CREATE TABLE `ims_ss48_match_user_price_log` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uid` int(10) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT '0.00',
  `addtime` int(10) DEFAULT NULL,
  `mark` text,
  `sp` char(1) DEFAULT '' COMMENT '正负标识 - +',
  `stype` char(1) DEFAULT '0' COMMENT '1 充值 2 提现 3 结算  0 全不',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Table structure for ims_ss48_match_user_view
-- ----------------------------
DROP TABLE IF EXISTS `ims_ss48_match_user_view`;
CREATE TABLE `ims_ss48_match_user_view` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uid` int(10) DEFAULT NULL,
  `muid` int(10) DEFAULT NULL,
  `viewNum` int(10) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Table structure for ims_ss48_match_view_pay
-- ----------------------------
DROP TABLE IF EXISTS `ims_ss48_match_view_pay`;
CREATE TABLE `ims_ss48_match_view_pay` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) DEFAULT NULL,
  `uid` int(10) DEFAULT NULL,
  `muid` int(10) DEFAULT NULL,
  `yaoshi` int(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Table structure for ims_ss48_match_zhuli_price_tx
-- ----------------------------
DROP TABLE IF EXISTS `ims_ss48_match_zhuli_price_tx`;
CREATE TABLE `ims_ss48_match_zhuli_price_tx` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `price` decimal(9,2) DEFAULT '0.00',
  `addtime` int(10) DEFAULT NULL,
  `uid` int(10) DEFAULT NULL,
  `state` char(1) DEFAULT '1' COMMENT '1  申请中 2 已提现',
  `bao` int(10) DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;
