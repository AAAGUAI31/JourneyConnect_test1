/*
SQLyog v10.2 
MySQL - 5.5.54-log : Database - www_sho2o_top
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`www_sho2o_top` /*!40100 DEFAULT CHARACTER SET utf8 */;

USE `www_sho2o_top`;

/*Table structure for table `ims_ss48_match_setup` */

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
  `chongzhi1` text COMMENT '充值会员',
  `chongzhi2` text COMMENT '充值金币',
  `gzh` varchar(500) DEFAULT NULL COMMENT '公众号关注二维码 客服点开专用',
  `startimg` varchar(500) DEFAULT NULL COMMENT '欢迎页面图片',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
