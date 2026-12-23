-- phpMyAdmin SQL Dump
-- version 4.0.4
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Dec 19, 2023 at 10:41 AM
-- Server version: 5.6.12-log
-- PHP Version: 5.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `bankdb`
--
CREATE DATABASE IF NOT EXISTS `bankdb` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `bankdb`;

-- --------------------------------------------------------

--
-- Table structure for table `baddibill_dep_passbook`
--

CREATE TABLE IF NOT EXISTS `baddibill_dep_passbook` (
  `casdat` date NOT NULL,
  `deposit` double NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `baddibill_report`
--

CREATE TABLE IF NOT EXISTS `baddibill_report` (
  `loanum` int(11) NOT NULL,
  `witdat` date NOT NULL,
  `witamt` double NOT NULL,
  `casdat` date NOT NULL,
  `deposit` double NOT NULL,
  `cusnameng` varchar(250) NOT NULL,
  `cusnamkan` varchar(250) NOT NULL,
  `cusid` int(250) NOT NULL,
  `dob` double(30,2) NOT NULL,
  `place` varchar(250) NOT NULL,
  `occ` varchar(250) NOT NULL,
  `cas` varchar(250) NOT NULL,
  `pri` varchar(250) NOT NULL,
  `gen` varchar(150) NOT NULL,
  `qua` varchar(250) NOT NULL,
  `mobnum` varchar(250) NOT NULL,
  `dccaccnum` varchar(250) NOT NULL,
  `pancarnum` varchar(250) NOT NULL,
  `aadcarnum` varchar(250) NOT NULL,
  `votorratcarnum` varchar(250) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitcus` varchar(250) NOT NULL,
  `intnam` varchar(250) NOT NULL,
  `dirnam` varchar(250) NOT NULL,
  `addr1` varchar(250) NOT NULL,
  `addr2` varchar(250) NOT NULL,
  `addr3` varchar(250) NOT NULL,
  `kanaddr1` varchar(250) NOT NULL,
  `kanaddr2` varchar(250) NOT NULL,
  `kanaddr3` varchar(250) NOT NULL,
  `placekan` varchar(250) NOT NULL,
  `occkan` varchar(250) NOT NULL,
  `caskan` varchar(250) NOT NULL,
  `prikan` varchar(250) NOT NULL,
  `quakan` varchar(250) NOT NULL,
  `intnamkan` varchar(250) NOT NULL,
  `dirnamkan` varchar(250) NOT NULL,
  `acr` int(11) NOT NULL,
  `gun` int(11) NOT NULL,
  `surnum` varchar(100) NOT NULL,
  `lanpla` varchar(250) NOT NULL,
  `shanum` int(250) NOT NULL DEFAULT '0',
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=656745 ;

-- --------------------------------------------------------

--
-- Table structure for table `baddibill_wit_passbook`
--

CREATE TABLE IF NOT EXISTS `baddibill_wit_passbook` (
  `casdat` date NOT NULL,
  `withdraw` double NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `balancesheet`
--

CREATE TABLE IF NOT EXISTS `balancesheet` (
  `head` varchar(200) NOT NULL,
  `heanameng` varchar(200) NOT NULL,
  `heanamkan` varchar(200) NOT NULL,
  `ob` double NOT NULL,
  `idnum` int(11) NOT NULL AUTO_INCREMENT,
  `identity` varchar(250) NOT NULL,
  `heakan` varchar(250) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=11902 ;

-- --------------------------------------------------------

--
-- Table structure for table `balancesheetdesign`
--

CREATE TABLE IF NOT EXISTS `balancesheetdesign` (
  `head` varchar(250) NOT NULL,
  `liaord` int(11) NOT NULL,
  `assord` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `banktransaction`
--

CREATE TABLE IF NOT EXISTS `banktransaction` (
  `bannameng` varchar(250) NOT NULL,
  `acctypeng` varchar(250) NOT NULL,
  `accnameng` varchar(250) NOT NULL,
  `deb` double NOT NULL,
  `cre` double NOT NULL,
  `traby` int(5) NOT NULL,
  `nar` varchar(100) NOT NULL,
  `casdat` date NOT NULL,
  `idnum` int(200) NOT NULL AUTO_INCREMENT,
  `vounum` varchar(100) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=1852 ;

-- --------------------------------------------------------

--
-- Table structure for table `branchmaster`
--

CREATE TABLE IF NOT EXISTS `branchmaster` (
  `branameng` varchar(250) NOT NULL,
  `branamkan` varchar(250) NOT NULL,
  `bracod` varchar(150) NOT NULL,
  `braplaeng` varchar(200) NOT NULL,
  `braplakan` varchar(200) NOT NULL,
  `incnameng` varchar(150) NOT NULL,
  `incnamkan` varchar(150) NOT NULL,
  `mobnum` varchar(30) NOT NULL,
  `phonum` varchar(30) NOT NULL,
  `sta` int(5) NOT NULL,
  `font2nd` varchar(20) NOT NULL DEFAULT '0',
  `font2ndtyp` varchar(20) NOT NULL DEFAULT '0',
  `allvoupri` int(5) NOT NULL,
  `allpasoffper` int(5) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  `otplog` int(5) NOT NULL DEFAULT '2',
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

-- --------------------------------------------------------

--
-- Table structure for table `carrierprofitorloss`
--

CREATE TABLE IF NOT EXISTS `carrierprofitorloss` (
  `date` date NOT NULL,
  `headname` varchar(250) NOT NULL,
  `profit` double NOT NULL,
  `loss` double NOT NULL,
  `bracod` varchar(150) NOT NULL,
  `heakan` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

-- --------------------------------------------------------

--
-- Table structure for table `casher_tran`
--

CREATE TABLE IF NOT EXISTS `casher_tran` (
  `dat` date NOT NULL,
  `heanam` int(100) NOT NULL,
  `hedtyp` varchar(250) NOT NULL,
  `agenum` int(250) NOT NULL,
  `accnum` int(11) NOT NULL,
  `cernum` varchar(250) NOT NULL,
  `tratyp` int(11) NOT NULL,
  `entfee` double(15,2) NOT NULL,
  `sercha` double(15,2) NOT NULL,
  `misc` float(15,2) NOT NULL,
  `amo` double(15,2) NOT NULL,
  `intamo` double(15,2) NOT NULL,
  `panamo` double(15,2) NOT NULL,
  `sbamo` double(15,2) NOT NULL,
  `misamo` double(15,2) NOT NULL,
  `comamo` double(15,2) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `cusnam` varchar(250) NOT NULL,
  `nar` varchar(250) NOT NULL,
  `ide` int(100) NOT NULL,
  `sta` int(5) NOT NULL DEFAULT '1',
  `voutyp` int(11) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=38902 ;

-- --------------------------------------------------------

--
-- Table structure for table `cashinhand`
--

CREATE TABLE IF NOT EXISTS `cashinhand` (
  `date` date NOT NULL,
  `cash` double NOT NULL,
  `bracod` varchar(70) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

-- --------------------------------------------------------

--
-- Table structure for table `caste`
--

CREATE TABLE IF NOT EXISTS `caste` (
  `caseng` varchar(60) NOT NULL,
  `caskan` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `contra_tran`
--

CREATE TABLE IF NOT EXISTS `contra_tran` (
  `dat` date NOT NULL,
  `heanam` int(100) NOT NULL,
  `hedtyp` varchar(250) NOT NULL,
  `agenum` int(250) NOT NULL,
  `accnum` int(11) NOT NULL,
  `cernum` varchar(250) NOT NULL,
  `tratyp` int(11) NOT NULL,
  `entfee` double(15,2) NOT NULL,
  `sercha` double(15,2) NOT NULL,
  `misc` float(15,2) NOT NULL,
  `amo` double(15,2) NOT NULL,
  `intamo` double(15,2) NOT NULL,
  `panamo` double(15,2) NOT NULL,
  `sbamo` double(15,2) NOT NULL,
  `misamo` double(15,2) NOT NULL,
  `comamo` double(15,2) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `cusnam` varchar(250) NOT NULL,
  `nar` varchar(250) NOT NULL,
  `sbtyp` varchar(250) NOT NULL,
  `sbaccnum` int(200) NOT NULL,
  `traby` int(11) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `ide` int(100) NOT NULL,
  `sta` int(5) NOT NULL DEFAULT '1',
  `voutyp` int(11) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2035 ;

-- --------------------------------------------------------

--
-- Table structure for table `createbankaccountname`
--

CREATE TABLE IF NOT EXISTS `createbankaccountname` (
  `bannameng` varchar(250) NOT NULL,
  `acctypeng` varchar(250) NOT NULL,
  `accnameng` varchar(250) NOT NULL,
  `accnamkan` varchar(250) NOT NULL,
  `bracod` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `createbankaccounttype`
--

CREATE TABLE IF NOT EXISTS `createbankaccounttype` (
  `acctypeng` varchar(250) NOT NULL,
  `acctypkan` varchar(250) NOT NULL,
  `acctyp` int(5) NOT NULL,
  `IDNO` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`IDNO`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=9 ;

-- --------------------------------------------------------

--
-- Table structure for table `createbankmaster`
--

CREATE TABLE IF NOT EXISTS `createbankmaster` (
  `bannameng` varchar(250) NOT NULL,
  `bannamkan` varchar(250) NOT NULL,
  `ifsccode` varchar(250) NOT NULL,
  `place` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `createotheraccount`
--

CREATE TABLE IF NOT EXISTS `createotheraccount` (
  `selheanameng` varchar(200) NOT NULL,
  `selsubnameng` varchar(200) NOT NULL,
  `accnameng` varchar(200) NOT NULL,
  `accnamkan` varchar(200) NOT NULL,
  `bracod` varchar(150) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=129 ;

-- --------------------------------------------------------

--
-- Table structure for table `createotherhead`
--

CREATE TABLE IF NOT EXISTS `createotherhead` (
  `heanameng` varchar(200) NOT NULL,
  `heanamkan` varchar(200) NOT NULL,
  `bracod` varchar(150) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=21 ;

-- --------------------------------------------------------

--
-- Table structure for table `createothersubhead`
--

CREATE TABLE IF NOT EXISTS `createothersubhead` (
  `selheanameng` varchar(200) NOT NULL,
  `subnameng` varchar(200) NOT NULL,
  `subnamkan` varchar(200) NOT NULL,
  `bracod` varchar(150) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=100007 ;

-- --------------------------------------------------------

--
-- Table structure for table `createpigmyagent`
--

CREATE TABLE IF NOT EXISTS `createpigmyagent` (
  `pigdep` varchar(200) NOT NULL,
  `agenum` int(100) NOT NULL,
  `agenameng` varchar(200) NOT NULL,
  `agenamkan` varchar(200) NOT NULL,
  `agejoidat` date NOT NULL,
  `agemobnum` varchar(30) NOT NULL,
  `agequa` varchar(100) NOT NULL,
  `agecom` double NOT NULL,
  `dedcom` double NOT NULL,
  `clodat` date NOT NULL,
  `bracod` varchar(90) NOT NULL,
  `sbname` varchar(200) NOT NULL,
  `sbaccnum` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `createrdagent`
--

CREATE TABLE IF NOT EXISTS `createrdagent` (
  `rddep` varchar(200) NOT NULL,
  `agenum` int(80) NOT NULL,
  `agenameng` varchar(250) NOT NULL,
  `agenamkan` varchar(250) NOT NULL,
  `agejoidat` date NOT NULL,
  `agemobnum` varchar(30) NOT NULL,
  `agequa` varchar(50) NOT NULL,
  `agecom` double NOT NULL,
  `clodat` date NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `sbname` varchar(200) NOT NULL,
  `sbaccnum` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE IF NOT EXISTS `customer` (
  `bracod` varchar(100) NOT NULL,
  `casnameng` varchar(250) NOT NULL,
  `casnamkan` varchar(250) NOT NULL,
  `cusid` int(100) NOT NULL,
  `dat` date NOT NULL,
  `cusnameng` varchar(250) NOT NULL,
  `dob` date NOT NULL,
  `pla` varchar(250) NOT NULL,
  `occ` varchar(250) NOT NULL,
  `cas` varchar(250) NOT NULL,
  `pri` varchar(250) NOT NULL,
  `gen` int(5) NOT NULL,
  `qua` varchar(100) NOT NULL,
  `mobnum` varchar(30) NOT NULL,
  `phonum` varchar(30) NOT NULL,
  `pancarnum` varchar(50) NOT NULL,
  `aadcarnum` varchar(50) NOT NULL,
  `votcarnumorratcarnum` varchar(50) NOT NULL,
  `nomnameng` varchar(250) NOT NULL,
  `relwitcuseng` varchar(100) NOT NULL,
  `intnum` int(25) NOT NULL,
  `dirnam` varchar(250) NOT NULL,
  `cusnamkan` varchar(250) NOT NULL,
  `joista` int(5) NOT NULL,
  `addr1` varchar(150) NOT NULL,
  `addr2` varchar(150) NOT NULL,
  `addr3` varchar(150) NOT NULL,
  `kanaddr1` varchar(150) NOT NULL,
  `kanaddr2` varchar(150) NOT NULL,
  `kanaddr3` varchar(150) NOT NULL,
  `ratcarnum` varchar(100) NOT NULL DEFAULT '0',
  `inccerno` varchar(100) NOT NULL DEFAULT '0',
  `inccerdat` date NOT NULL DEFAULT '1986-01-01',
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=67201 ;

-- --------------------------------------------------------

--
-- Table structure for table `datelock`
--

CREATE TABLE IF NOT EXISTS `datelock` (
  `locdat` date NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `dcb_report`
--

CREATE TABLE IF NOT EXISTS `dcb_report` (
  `loanum` int(150) NOT NULL,
  `demsusti` double NOT NULL,
  `demchalti` double NOT NULL,
  `demtot` double NOT NULL,
  `colsusti` double NOT NULL,
  `colchalti` double NOT NULL,
  `coltot` double NOT NULL,
  `balsusti` double NOT NULL,
  `balchalti` double NOT NULL,
  `baltot` double NOT NULL,
  `cusid` int(150) NOT NULL,
  `cusnameng` varchar(250) NOT NULL,
  `cusnamkan` varchar(250) NOT NULL,
  `pla` varchar(250) NOT NULL,
  `cas` varchar(250) NOT NULL,
  `pri` varchar(250) NOT NULL,
  `mobnum` int(20) NOT NULL,
  `addr1` varchar(250) NOT NULL,
  `addr2` varchar(250) NOT NULL,
  `addr3` varchar(250) NOT NULL,
  `kaddr1` varchar(250) NOT NULL,
  `kaddr2` varchar(250) NOT NULL,
  `kaddr3` varchar(250) NOT NULL,
  `palkan` varchar(250) NOT NULL,
  `caskan` varchar(250) NOT NULL,
  `prikan` varchar(250) NOT NULL,
  `occ` varchar(250) NOT NULL,
  `occkan` varchar(250) NOT NULL,
  `qua` varchar(250) NOT NULL,
  `quakan` varchar(250) NOT NULL,
  `dccaccnum` varchar(250) NOT NULL,
  `pancarnum` varchar(250) NOT NULL,
  `aadcarnum` varchar(250) NOT NULL,
  `ratcarnum` varchar(250) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitcus` varchar(250) NOT NULL,
  `intnam` varchar(250) NOT NULL,
  `intnamkan` varchar(250) NOT NULL,
  `dirnam` varchar(250) NOT NULL,
  `dirnamkan` varchar(250) NOT NULL,
  `idno` int(250) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4299 ;

-- --------------------------------------------------------

--
-- Table structure for table `defaulter_list`
--

CREATE TABLE IF NOT EXISTS `defaulter_list` (
  `cusid` int(11) NOT NULL,
  `cusnam` varchar(250) NOT NULL,
  `mobno` varchar(20) NOT NULL,
  `loanam` varchar(200) NOT NULL,
  `loanum` int(100) NOT NULL,
  `defamo` double(15,2) NOT NULL,
  `sur1` varchar(250) NOT NULL,
  `sur1mob` varchar(20) NOT NULL,
  `sur2` varchar(250) NOT NULL,
  `sur2mob` varchar(20) NOT NULL,
  `sur3` varchar(250) NOT NULL,
  `sur3mob` varchar(20) NOT NULL,
  `bracod` varchar(20) NOT NULL,
  `idno` int(100) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `denomination_heads`
--

CREATE TABLE IF NOT EXISTS `denomination_heads` (
  `amount` int(250) NOT NULL,
  `idno` int(100) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=11 ;

-- --------------------------------------------------------

--
-- Table structure for table `depositeloannew`
--

CREATE TABLE IF NOT EXISTS `depositeloannew` (
  `loahea` varchar(250) NOT NULL,
  `typofloa` varchar(250) NOT NULL,
  `loanum` int(100) NOT NULL,
  `loadat` date NOT NULL,
  `cusid` int(100) NOT NULL,
  `sur1` int(100) NOT NULL,
  `sur2` int(100) NOT NULL,
  `sur3` int(100) NOT NULL,
  `dirnam` varchar(250) NOT NULL,
  `posloa` double NOT NULL,
  `sanloa` double NOT NULL,
  `loaper` double NOT NULL,
  `intper` double NOT NULL,
  `panintper` double NOT NULL,
  `clodat` date NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=713 ;

-- --------------------------------------------------------

--
-- Table structure for table `depositfdnew`
--

CREATE TABLE IF NOT EXISTS `depositfdnew` (
  `casdat` date NOT NULL,
  `prodat` date NOT NULL,
  `accnum` int(100) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `cusid` int(100) NOT NULL,
  `guanam` varchar(250) NOT NULL,
  `relwitgua` varchar(100) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitcus` varchar(100) NOT NULL,
  `traby` int(10) NOT NULL,
  `offer` varchar(250) NOT NULL,
  `extintper` double NOT NULL,
  `depamo` double NOT NULL,
  `matdat` date NOT NULL,
  `intper` double NOT NULL,
  `matamo` double NOT NULL,
  `typoffd` varchar(250) NOT NULL,
  `opevounum` varchar(100) NOT NULL,
  `clovounum` varchar(100) NOT NULL,
  `opechenum` varchar(100) NOT NULL,
  `clochenum` varchar(100) NOT NULL,
  `witdat` date NOT NULL,
  `witamo` double NOT NULL,
  `wittraby` int(10) NOT NULL,
  `witintper` double NOT NULL,
  `witintamo` double NOT NULL,
  `witusenam` varchar(250) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `sbintamo` double NOT NULL,
  `nar` varchar(100) NOT NULL,
  `proamo` double NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `deptyp` int(10) NOT NULL,
  `joi` int(11) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2295 ;

-- --------------------------------------------------------

--
-- Table structure for table `depositloanfledgedetail`
--

CREATE TABLE IF NOT EXISTS `depositloanfledgedetail` (
  `loahea` int(10) NOT NULL,
  `typofloa` varchar(250) NOT NULL,
  `loanum` int(100) NOT NULL,
  `accnum` int(100) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `agenum` int(100) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=741 ;

-- --------------------------------------------------------

--
-- Table structure for table `depositpigmynew`
--

CREATE TABLE IF NOT EXISTS `depositpigmynew` (
  `typofpig` varchar(250) NOT NULL,
  `depdat` date NOT NULL,
  `agenum` int(100) NOT NULL,
  `cusid` int(100) NOT NULL,
  `accnum` int(100) NOT NULL,
  `macnam` varchar(250) NOT NULL,
  `clodat` date NOT NULL,
  `cloamo` double NOT NULL,
  `gurnam` varchar(250) NOT NULL,
  `relwitgur` varchar(100) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitcus` varchar(100) NOT NULL,
  `offer` varchar(250) NOT NULL,
  `matdat` date NOT NULL,
  `intamo` double NOT NULL,
  `comper` double NOT NULL,
  `comamo` double NOT NULL,
  `misc` double NOT NULL,
  `intper` double NOT NULL,
  `extintper` double NOT NULL,
  `witusenam` varchar(250) NOT NULL,
  `nar` varchar(100) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `traby` int(10) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `trato` varchar(250) NOT NULL,
  `traaccnum` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `depositrdnew`
--

CREATE TABLE IF NOT EXISTS `depositrdnew` (
  `typofrd` varchar(250) NOT NULL,
  `depdat` date NOT NULL,
  `agenum` int(100) NOT NULL,
  `cusid` int(100) NOT NULL,
  `accnum` int(100) NOT NULL,
  `macnam` varchar(250) NOT NULL,
  `clodat` date NOT NULL,
  `cloamo` double NOT NULL,
  `gurnam` varchar(250) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitcust` varchar(100) NOT NULL,
  `relwitgur` varchar(100) NOT NULL,
  `offer` varchar(250) NOT NULL,
  `matdat` date NOT NULL,
  `intamo` double NOT NULL,
  `intper` double NOT NULL,
  `extintper` double NOT NULL,
  `comper` double NOT NULL,
  `witusenam` varchar(250) NOT NULL,
  `comamo` double NOT NULL,
  `nar` varchar(50) NOT NULL,
  `misc` int(10) NOT NULL,
  `traby` int(5) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `instyp` int(5) NOT NULL,
  `insamo` double NOT NULL,
  `matamo` double NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `sta` int(5) NOT NULL,
  `wittraby` int(5) NOT NULL,
  `noofins` int(100) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `depositsbnew`
--

CREATE TABLE IF NOT EXISTS `depositsbnew` (
  `typofsb` varchar(250) NOT NULL,
  `accnum` int(200) NOT NULL,
  `depdat` date NOT NULL,
  `cusid` int(100) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitcus` varchar(100) NOT NULL,
  `pasfee` double NOT NULL,
  `entfee` double NOT NULL,
  `mis` double NOT NULL,
  `clodat` date NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `joi` int(11) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=8560 ;

-- --------------------------------------------------------

--
-- Table structure for table `deposittermnew`
--

CREATE TABLE IF NOT EXISTS `deposittermnew` (
  `casdat` date NOT NULL,
  `intdat` date NOT NULL,
  `accnum` int(100) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `cusid` int(100) NOT NULL,
  `gurnam` varchar(250) NOT NULL,
  `relwitgur` varchar(100) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitnom` varchar(100) NOT NULL,
  `traby` int(5) NOT NULL,
  `offer` varchar(250) NOT NULL,
  `extintper` varchar(25) NOT NULL,
  `depamo` double NOT NULL,
  `matdat` date NOT NULL,
  `intper` double NOT NULL,
  `matamo` double NOT NULL,
  `misamo` double NOT NULL,
  `typofterm` varchar(250) NOT NULL,
  `witdat` date NOT NULL,
  `witamo` double NOT NULL,
  `wittraby` int(5) NOT NULL,
  `witintper` double NOT NULL,
  `witintamo` double NOT NULL,
  `witusenam` varchar(250) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `deptyp` int(5) NOT NULL,
  `sbintamo` double NOT NULL,
  `nar` varchar(100) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `opechenum` varchar(100) NOT NULL,
  `clochenum` varchar(100) NOT NULL,
  `clovounum` varchar(100) NOT NULL,
  `opevounum` varchar(100) NOT NULL,
  `joi` int(11) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5458 ;

-- --------------------------------------------------------

--
-- Table structure for table `deposit_loan_tran`
--

CREATE TABLE IF NOT EXISTS `deposit_loan_tran` (
  `typofloa` varchar(250) NOT NULL,
  `loanum` int(100) NOT NULL,
  `casdat` date NOT NULL,
  `intdat` date NOT NULL,
  `duedat` date NOT NULL,
  `witamt` double NOT NULL,
  `loapaid` double NOT NULL,
  `intpaid` double NOT NULL,
  `panintpaid` double NOT NULL,
  `misc` double NOT NULL,
  `intper` double NOT NULL,
  `panintper` double NOT NULL,
  `nar` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `traby` int(30) NOT NULL,
  `idnum` int(100) NOT NULL AUTO_INCREMENT,
  `bracod` varchar(100) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `trato` varchar(250) NOT NULL,
  `traaccnum` int(150) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=1593 ;

-- --------------------------------------------------------

--
-- Table structure for table `designation`
--

CREATE TABLE IF NOT EXISTS `designation` (
  `deseng` varchar(250) NOT NULL,
  `deskan` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `dump_errors`
--

CREATE TABLE IF NOT EXISTS `dump_errors` (
  `heanam` varchar(250) NOT NULL,
  `recno` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `dump_tables`
--

CREATE TABLE IF NOT EXISTS `dump_tables` (
  `heanam` varchar(250) NOT NULL,
  `yesorno` int(11) NOT NULL DEFAULT '0',
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=25 ;

-- --------------------------------------------------------

--
-- Table structure for table `editbanktransaction`
--

CREATE TABLE IF NOT EXISTS `editbanktransaction` (
  `bannameng` varchar(250) NOT NULL,
  `acctypeng` varchar(250) NOT NULL,
  `accnameng` varchar(250) NOT NULL,
  `deb` double NOT NULL,
  `cre` double NOT NULL,
  `traby` int(5) NOT NULL,
  `nar` varchar(100) NOT NULL,
  `casdat` date NOT NULL,
  `idnum` int(200) NOT NULL AUTO_INCREMENT,
  `vounum` varchar(100) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4439 ;

-- --------------------------------------------------------

--
-- Table structure for table `editcreatepigmyagent`
--

CREATE TABLE IF NOT EXISTS `editcreatepigmyagent` (
  `pigdep` varchar(200) NOT NULL,
  `agenum` int(100) NOT NULL,
  `agenameng` varchar(200) NOT NULL,
  `agenamkan` varchar(200) NOT NULL,
  `agejoidat` date NOT NULL,
  `agemobnum` varchar(30) NOT NULL,
  `agequa` varchar(100) NOT NULL,
  `agecom` double NOT NULL,
  `dedcom` double NOT NULL,
  `clodat` date NOT NULL,
  `bracod` varchar(90) NOT NULL,
  `sbname` varchar(200) NOT NULL,
  `sbaccnum` int(100) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `editcreaterdagent`
--

CREATE TABLE IF NOT EXISTS `editcreaterdagent` (
  `rddep` varchar(200) NOT NULL,
  `agenum` int(80) NOT NULL,
  `agenameng` varchar(250) NOT NULL,
  `agenamkan` varchar(250) NOT NULL,
  `agejoidat` date NOT NULL,
  `agemobnum` varchar(30) NOT NULL,
  `agequa` varchar(50) NOT NULL,
  `agecom` double NOT NULL,
  `clodat` date NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `sbname` varchar(200) NOT NULL,
  `sbaccnum` int(100) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `editcustomer`
--

CREATE TABLE IF NOT EXISTS `editcustomer` (
  `bracod` varchar(100) NOT NULL,
  `casnameng` varchar(250) NOT NULL,
  `casnamkan` varchar(250) NOT NULL,
  `cusid` int(100) NOT NULL,
  `dat` date NOT NULL,
  `cusnameng` varchar(250) NOT NULL,
  `dob` date NOT NULL,
  `pla` varchar(250) NOT NULL,
  `occ` varchar(250) NOT NULL,
  `cas` varchar(250) NOT NULL,
  `pri` varchar(20) NOT NULL,
  `gen` int(5) NOT NULL,
  `qua` varchar(100) NOT NULL,
  `mobnum` varchar(30) NOT NULL,
  `phonum` varchar(50) NOT NULL,
  `pancarnum` varchar(50) NOT NULL,
  `aadcarnum` varchar(50) NOT NULL,
  `votcarnumorratcarnum` varchar(50) NOT NULL,
  `nomnameng` varchar(250) NOT NULL,
  `relwitcuseng` varchar(100) NOT NULL,
  `intnum` int(25) NOT NULL,
  `dirnam` varchar(250) NOT NULL,
  `cusnamkan` varchar(250) NOT NULL,
  `joista` int(5) NOT NULL,
  `addr1` varchar(150) NOT NULL,
  `addr2` varchar(150) NOT NULL,
  `addr3` varchar(150) NOT NULL,
  `kanaddr1` varchar(150) NOT NULL,
  `kanaddr2` varchar(150) NOT NULL,
  `kanaddr3` varchar(150) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=240 ;

-- --------------------------------------------------------

--
-- Table structure for table `editdepositeloannew`
--

CREATE TABLE IF NOT EXISTS `editdepositeloannew` (
  `loahea` varchar(250) NOT NULL,
  `typofloa` varchar(250) NOT NULL,
  `loanum` int(11) NOT NULL,
  `loadat` date NOT NULL,
  `cusid` int(11) NOT NULL,
  `sur1` int(11) NOT NULL,
  `sur2` int(11) NOT NULL,
  `sur3` int(11) NOT NULL,
  `dirnam` varchar(250) NOT NULL,
  `posloa` double NOT NULL,
  `sanloa` double NOT NULL,
  `loaper` double NOT NULL,
  `intper` double NOT NULL,
  `panintper` double NOT NULL,
  `clodat` date NOT NULL,
  `bracod` varchar(250) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=25 ;

-- --------------------------------------------------------

--
-- Table structure for table `editdepositfdnew`
--

CREATE TABLE IF NOT EXISTS `editdepositfdnew` (
  `casdat` date NOT NULL,
  `prodat` date NOT NULL,
  `accnum` int(11) NOT NULL,
  `cernum` varchar(150) NOT NULL,
  `cusid` int(11) NOT NULL,
  `guanam` varchar(250) NOT NULL,
  `relwitgua` varchar(100) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitcus` varchar(100) NOT NULL,
  `traby` int(11) NOT NULL,
  `offer` varchar(250) NOT NULL,
  `extintper` int(11) NOT NULL,
  `depamo` double NOT NULL,
  `matdat` date NOT NULL,
  `intper` double NOT NULL,
  `matamo` double NOT NULL,
  `typoffd` varchar(250) NOT NULL,
  `opevounum` varchar(150) NOT NULL,
  `clovounum` varchar(150) NOT NULL,
  `opechenum` varchar(150) NOT NULL,
  `clochenum` varchar(150) NOT NULL,
  `witdat` date NOT NULL,
  `witamo` double NOT NULL,
  `wittraby` int(11) NOT NULL,
  `witintper` double NOT NULL,
  `witintamo` double NOT NULL,
  `witusenam` varchar(250) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `sbintamo` double NOT NULL,
  `nar` varchar(200) NOT NULL,
  `proamo` double NOT NULL,
  `bracod` varchar(200) NOT NULL,
  `deptyp` int(11) NOT NULL,
  `joi` int(11) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(200) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=20 ;

-- --------------------------------------------------------

--
-- Table structure for table `editdepositpigmynew`
--

CREATE TABLE IF NOT EXISTS `editdepositpigmynew` (
  `typofpig` varchar(250) NOT NULL,
  `depdat` date NOT NULL,
  `agenum` int(100) NOT NULL,
  `cusid` int(100) NOT NULL,
  `accnum` int(100) NOT NULL,
  `macnam` varchar(250) NOT NULL,
  `clodat` date NOT NULL,
  `cloamo` double NOT NULL,
  `gurnam` varchar(250) NOT NULL,
  `relwitgur` varchar(100) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitcus` varchar(100) NOT NULL,
  `offer` varchar(100) NOT NULL,
  `matdat` date NOT NULL,
  `intamo` double NOT NULL,
  `comper` double NOT NULL,
  `comamo` double NOT NULL,
  `misc` double NOT NULL,
  `intper` double NOT NULL,
  `extintper` double NOT NULL,
  `witusenam` varchar(250) NOT NULL,
  `nar` varchar(250) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `traby` int(100) NOT NULL,
  `bracod` varchar(10) NOT NULL,
  `creusenam` varchar(100) NOT NULL,
  `chenum` varchar(250) NOT NULL,
  `trato` varchar(2) NOT NULL,
  `traaccnum` int(11) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `editdepositrdnew`
--

CREATE TABLE IF NOT EXISTS `editdepositrdnew` (
  `typofrd` varchar(250) NOT NULL,
  `depdat` date NOT NULL,
  `agenum` int(100) NOT NULL,
  `cusid` int(100) NOT NULL,
  `accnum` int(100) NOT NULL,
  `macnam` varchar(250) NOT NULL,
  `clodat` date NOT NULL,
  `cloamo` double NOT NULL,
  `gurnam` varchar(250) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitcust` varchar(100) NOT NULL,
  `relwitgur` varchar(100) NOT NULL,
  `offer` varchar(250) NOT NULL,
  `matdat` date NOT NULL,
  `intamo` double NOT NULL,
  `intper` double NOT NULL,
  `extintper` double NOT NULL,
  `comper` double NOT NULL,
  `witusenam` varchar(250) NOT NULL,
  `comamo` double NOT NULL,
  `nar` varchar(250) NOT NULL,
  `misc` double NOT NULL,
  `traby` int(5) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `instyp` int(5) NOT NULL,
  `insamo` double NOT NULL,
  `matamo` double NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `sta` int(5) NOT NULL,
  `wittraby` int(5) NOT NULL,
  `noofins` int(100) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `editdepositsbnew`
--

CREATE TABLE IF NOT EXISTS `editdepositsbnew` (
  `typofsb` varchar(250) NOT NULL,
  `accnum` varchar(100) NOT NULL,
  `depdat` date NOT NULL,
  `cusid` int(100) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitcus` varchar(100) NOT NULL,
  `pasfee` double NOT NULL,
  `entfee` double NOT NULL,
  `mis` double NOT NULL,
  `clodat` date NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `joi` int(11) NOT NULL,
  `edidat` date NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=78 ;

-- --------------------------------------------------------

--
-- Table structure for table `editdeposittermnew`
--

CREATE TABLE IF NOT EXISTS `editdeposittermnew` (
  `casdat` date NOT NULL,
  `intdat` date NOT NULL,
  `accnum` int(11) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `cusid` int(11) NOT NULL,
  `gurnam` varchar(250) NOT NULL,
  `relwitgur` varchar(100) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitnom` varchar(100) NOT NULL,
  `traby` int(11) NOT NULL,
  `offer` varchar(250) NOT NULL,
  `extintper` double NOT NULL,
  `depamo` double NOT NULL,
  `matdat` date NOT NULL,
  `intper` double NOT NULL,
  `matamo` double NOT NULL,
  `misamo` double NOT NULL,
  `typofterm` varchar(250) NOT NULL,
  `witdat` date NOT NULL,
  `witamo` double NOT NULL,
  `wittraby` int(11) NOT NULL,
  `witintper` int(11) NOT NULL,
  `witintamo` double NOT NULL,
  `witusenam` varchar(250) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `deptyp` int(11) NOT NULL,
  `sbintamo` double NOT NULL,
  `nar` varchar(250) NOT NULL,
  `bracod` varchar(200) NOT NULL,
  `opechenum` varchar(200) NOT NULL,
  `clochenum` varchar(200) NOT NULL,
  `clovounum` varchar(200) NOT NULL,
  `opevounum` varchar(200) NOT NULL,
  `joi` int(11) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=152 ;

-- --------------------------------------------------------

--
-- Table structure for table `editdeposit_loan_tran`
--

CREATE TABLE IF NOT EXISTS `editdeposit_loan_tran` (
  `typofloa` varchar(250) NOT NULL,
  `loanum` int(100) NOT NULL,
  `casdat` date NOT NULL,
  `intdat` date NOT NULL,
  `duedat` date NOT NULL,
  `witamt` double NOT NULL,
  `loapaid` double NOT NULL,
  `intpaid` double NOT NULL,
  `panintpaid` double NOT NULL,
  `misc` double NOT NULL,
  `intper` double NOT NULL,
  `panintper` double NOT NULL,
  `nar` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `traby` int(30) NOT NULL,
  `idnum` int(100) NOT NULL AUTO_INCREMENT,
  `bracod` varchar(100) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `trato` varchar(250) NOT NULL,
  `traaccnum` int(150) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=35 ;

-- --------------------------------------------------------

--
-- Table structure for table `editfdprovision`
--

CREATE TABLE IF NOT EXISTS `editfdprovision` (
  `typoffd` varchar(250) NOT NULL,
  `accnum` int(100) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `prodat` date NOT NULL,
  `proamo` double NOT NULL,
  `intamo` double NOT NULL,
  `oldamo` double NOT NULL,
  `idnum` int(100) NOT NULL AUTO_INCREMENT,
  `creusenam` varchar(250) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3186 ;

-- --------------------------------------------------------

--
-- Table structure for table `editfixeddepositeoffer`
--

CREATE TABLE IF NOT EXISTS `editfixeddepositeoffer` (
  `fixdepnameng` varchar(250) NOT NULL,
  `offnameng` varchar(250) NOT NULL,
  `offnamkan` varchar(250) NOT NULL,
  `extint` double NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `editfledgegold`
--

CREATE TABLE IF NOT EXISTS `editfledgegold` (
  `typofloa` varchar(250) NOT NULL,
  `loanum` int(250) NOT NULL,
  `ownnam` varchar(250) NOT NULL,
  `itenam` varchar(250) NOT NULL,
  `numofite` int(100) NOT NULL,
  `golwei` double NOT NULL,
  `kacwei` double NOT NULL,
  `netwei` double NOT NULL,
  `pergraval` double NOT NULL,
  `pacnum` varchar(250) NOT NULL,
  `valuator` varchar(250) NOT NULL,
  `bracod` varchar(200) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `editfledgehouse`
--

CREATE TABLE IF NOT EXISTS `editfledgehouse` (
  `typofloa` varchar(250) NOT NULL,
  `uttnum` varchar(250) NOT NULL,
  `loanum` int(100) NOT NULL,
  `ownnam` varchar(250) NOT NULL,
  `hounum` varchar(250) NOT NULL,
  `pla` varchar(250) NOT NULL,
  `typofcon` varchar(250) NOT NULL,
  `valuation` varchar(100) NOT NULL,
  `valuator` varchar(250) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `editfledgeland`
--

CREATE TABLE IF NOT EXISTS `editfledgeland` (
  `typofloa` varchar(250) NOT NULL,
  `loanum` int(250) NOT NULL,
  `lanownnam` varchar(250) NOT NULL,
  `pla` varchar(250) NOT NULL,
  `uttnum` varchar(250) NOT NULL,
  `accr` int(11) NOT NULL,
  `gun` int(11) NOT NULL,
  `irrnonirr` int(11) NOT NULL,
  `cro` varchar(250) NOT NULL,
  `valuation` int(11) NOT NULL,
  `surnum` varchar(250) NOT NULL,
  `valuator` varchar(200) NOT NULL,
  `bracod` varchar(250) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `editfledgevehical`
--

CREATE TABLE IF NOT EXISTS `editfledgevehical` (
  `typofloa` varchar(250) NOT NULL,
  `loanum` int(11) NOT NULL,
  `ownnam` varchar(250) NOT NULL,
  `pla` varchar(250) NOT NULL,
  `vehnam` varchar(250) NOT NULL,
  `modyer` int(11) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `shonam` varchar(250) NOT NULL,
  `usetyp` varchar(150) NOT NULL,
  `insnam` varchar(200) NOT NULL,
  `insamo` double NOT NULL,
  `insdat` date NOT NULL,
  `insduedat` date NOT NULL,
  `bracod` varchar(200) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `editincomeexpense`
--

CREATE TABLE IF NOT EXISTS `editincomeexpense` (
  `heanameng` varchar(250) NOT NULL,
  `subnameng` varchar(250) NOT NULL,
  `traby` int(11) NOT NULL,
  `incom` double NOT NULL,
  `expence` double NOT NULL,
  `nar` varchar(200) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `idnum` int(11) NOT NULL AUTO_INCREMENT,
  `casdat` date NOT NULL,
  `chenum` varchar(200) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `bracod` varchar(200) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=151 ;

-- --------------------------------------------------------

--
-- Table structure for table `editinstallmentloan`
--

CREATE TABLE IF NOT EXISTS `editinstallmentloan` (
  `typofloa` varchar(250) NOT NULL,
  `loanum` int(100) NOT NULL,
  `loadat` date NOT NULL,
  `cusid` int(100) NOT NULL,
  `sur1` int(100) NOT NULL,
  `sur2` int(100) NOT NULL,
  `sur3` int(100) NOT NULL,
  `dirnam` varchar(250) NOT NULL,
  `sanamo` double NOT NULL,
  `noofins` int(20) NOT NULL,
  `clodat` date NOT NULL,
  `insamo` double NOT NULL,
  `instyp` int(10) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=62 ;

-- --------------------------------------------------------

--
-- Table structure for table `editinstalment_loan_tran`
--

CREATE TABLE IF NOT EXISTS `editinstalment_loan_tran` (
  `typofloa` varchar(250) NOT NULL,
  `loanum` int(100) NOT NULL,
  `casdat` date NOT NULL,
  `intdat` date NOT NULL,
  `duedat` date NOT NULL,
  `witamt` double NOT NULL,
  `loapaid` double NOT NULL,
  `intpaid` double NOT NULL,
  `panintpaid` double NOT NULL,
  `misc` double NOT NULL,
  `intper` double NOT NULL,
  `panintper` double NOT NULL,
  `nar` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `traby` int(5) NOT NULL,
  `idnum` int(60) NOT NULL AUTO_INCREMENT,
  `bracod` varchar(100) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `trato` varchar(250) NOT NULL,
  `traaccnum` int(150) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=214 ;

-- --------------------------------------------------------

--
-- Table structure for table `editjointcustomer`
--

CREATE TABLE IF NOT EXISTS `editjointcustomer` (
  `cusid` int(100) NOT NULL,
  `cusnam` varchar(250) NOT NULL,
  `mobnum` varchar(30) NOT NULL,
  `gen` int(5) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitcus` varchar(100) NOT NULL,
  `des` varchar(150) NOT NULL,
  `aut` int(20) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `idnum` int(100) NOT NULL AUTO_INCREMENT,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `editjointfd`
--

CREATE TABLE IF NOT EXISTS `editjointfd` (
  `typoffd` varchar(250) NOT NULL,
  `accnum` int(100) NOT NULL,
  `cusid` int(100) NOT NULL,
  `gurnam` varchar(250) NOT NULL,
  `relwitgur` varchar(100) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitnom` varchar(100) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `idnum` int(100) NOT NULL AUTO_INCREMENT,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `editjointsb`
--

CREATE TABLE IF NOT EXISTS `editjointsb` (
  `typofsb` varchar(250) NOT NULL,
  `accnum` int(100) NOT NULL,
  `cusid` int(100) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitcus` varchar(100) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `idnum` int(100) NOT NULL AUTO_INCREMENT,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `editjointterm`
--

CREATE TABLE IF NOT EXISTS `editjointterm` (
  `typofterm` varchar(250) NOT NULL,
  `accnum` int(100) NOT NULL,
  `cusid` int(100) NOT NULL,
  `gurnam` varchar(250) NOT NULL,
  `relwitgur` varchar(100) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitnom` varchar(100) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `idnum` int(100) NOT NULL AUTO_INCREMENT,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `editloanmaster`
--

CREATE TABLE IF NOT EXISTS `editloanmaster` (
  `typofloa` varchar(250) NOT NULL,
  `loanameng` varchar(250) NOT NULL,
  `loanamkan` varchar(250) NOT NULL,
  `loaint` double NOT NULL,
  `panint` double NOT NULL,
  `mis` double NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

-- --------------------------------------------------------

--
-- Table structure for table `editmasterdirector`
--

CREATE TABLE IF NOT EXISTS `editmasterdirector` (
  `dirnamkan` varchar(250) NOT NULL,
  `dirnameng` varchar(250) NOT NULL,
  `des` varchar(150) NOT NULL,
  `stadat` date NOT NULL,
  `enddat` date NOT NULL,
  `mobnum` varchar(30) NOT NULL,
  `addr` varchar(250) NOT NULL,
  `status` varchar(20) DEFAULT NULL,
  `bracod` varchar(100) DEFAULT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `editmasterfd`
--

CREATE TABLE IF NOT EXISTS `editmasterfd` (
  `fixdepnameng` varchar(250) NOT NULL,
  `fixdepnamkan` varchar(250) NOT NULL,
  `datofint` date NOT NULL,
  `matyea` int(50) NOT NULL,
  `matday` int(100) NOT NULL,
  `interest` double NOT NULL,
  `prematded` double NOT NULL,
  `loaondep` double NOT NULL,
  `intonloa` double NOT NULL,
  `sbintaftday` int(100) NOT NULL,
  `sbint` double NOT NULL,
  `dupcerfee` double NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

-- --------------------------------------------------------

--
-- Table structure for table `editmasterpigmy`
--

CREATE TABLE IF NOT EXISTS `editmasterpigmy` (
  `pigdepeng` varchar(250) NOT NULL,
  `pigdepkan` varchar(250) NOT NULL,
  `matday` int(100) NOT NULL,
  `interest` double NOT NULL,
  `dedbefday` int(100) NOT NULL,
  `dedint` double NOT NULL,
  `mis` double NOT NULL,
  `loaper` double NOT NULL,
  `loaint` double NOT NULL,
  `panint` double NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `editmasterrd`
--

CREATE TABLE IF NOT EXISTS `editmasterrd` (
  `rddepeng` varchar(250) NOT NULL,
  `rddepkan` varchar(250) NOT NULL,
  `fromon` int(100) NOT NULL,
  `tomon` int(100) NOT NULL,
  `interest` double NOT NULL,
  `dedint` double NOT NULL,
  `loaper` double NOT NULL,
  `loaint` double NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `mis` double NOT NULL,
  `panint` double NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `editmastersb`
--

CREATE TABLE IF NOT EXISTS `editmastersb` (
  `deptypeng` varchar(250) NOT NULL,
  `deptypkan` varchar(250) NOT NULL,
  `pasfee` double NOT NULL,
  `entfee` double NOT NULL,
  `mis` double NOT NULL,
  `duppasfee` double NOT NULL,
  `cheissfee` double NOT NULL,
  `minbalwitche` double NOT NULL,
  `minbalche` double NOT NULL,
  `mintraamo` double NOT NULL,
  `maxtraamo` double NOT NULL,
  `noofrow` int(50) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `editmastershare`
--

CREATE TABLE IF NOT EXISTS `editmastershare` (
  `shanameng` varchar(250) NOT NULL,
  `shanamkan` varchar(250) NOT NULL,
  `shastanum` int(100) NOT NULL,
  `shaendnum` int(100) NOT NULL,
  `memstanum` int(100) NOT NULL,
  `memendnum` int(100) NOT NULL,
  `facval` double NOT NULL,
  `entfee` double NOT NULL,
  `sercha` double NOT NULL,
  `mis` double NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

-- --------------------------------------------------------

--
-- Table structure for table `editmistransaction`
--

CREATE TABLE IF NOT EXISTS `editmistransaction` (
  `typofterm` varchar(250) NOT NULL,
  `casdat` date NOT NULL,
  `accnum` int(100) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `stadat` date NOT NULL,
  `enddat` date NOT NULL,
  `traby` int(5) NOT NULL,
  `trato` varchar(50) NOT NULL,
  `traamo` double NOT NULL,
  `idno` int(200) NOT NULL AUTO_INCREMENT,
  `traaccnum` int(80) NOT NULL,
  `nar` varchar(100) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=19 ;

-- --------------------------------------------------------

--
-- Table structure for table `editnewshare`
--

CREATE TABLE IF NOT EXISTS `editnewshare` (
  `selsha` varchar(250) NOT NULL,
  `shanum` int(100) NOT NULL,
  `shadat` date NOT NULL,
  `cusid` int(100) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitcus` varchar(100) NOT NULL,
  `clodat` date NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `edidat` date NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=16 ;

-- --------------------------------------------------------

--
-- Table structure for table `editnoninstallmentloan`
--

CREATE TABLE IF NOT EXISTS `editnoninstallmentloan` (
  `typofloa` varchar(250) NOT NULL,
  `loanum` int(11) NOT NULL,
  `loadat` date NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `cusid` int(11) NOT NULL,
  `sur1` int(11) NOT NULL,
  `sur2` int(11) NOT NULL,
  `sur3` int(11) NOT NULL,
  `dirnam` varchar(250) NOT NULL,
  `sanloa` double NOT NULL,
  `clodat` date NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=50 ;

-- --------------------------------------------------------

--
-- Table structure for table `editnoninstalment_loan_tran`
--

CREATE TABLE IF NOT EXISTS `editnoninstalment_loan_tran` (
  `typofloa` varchar(250) NOT NULL,
  `loanum` int(100) NOT NULL,
  `casdat` date NOT NULL,
  `intdat` date NOT NULL,
  `duedat` date NOT NULL,
  `witamt` double NOT NULL,
  `loapaid` double NOT NULL,
  `intpaid` double NOT NULL,
  `panintpaid` double NOT NULL,
  `misc` double NOT NULL,
  `panintper` double NOT NULL,
  `nar` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `traby` int(5) NOT NULL,
  `idnum` int(200) NOT NULL AUTO_INCREMENT,
  `bracod` varchar(100) NOT NULL,
  `intper` double NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `trato` varchar(250) NOT NULL,
  `traaccnum` int(150) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=273 ;

-- --------------------------------------------------------

--
-- Table structure for table `editothertransaction`
--

CREATE TABLE IF NOT EXISTS `editothertransaction` (
  `heanameng` varchar(250) NOT NULL,
  `subnameng` varchar(250) NOT NULL,
  `accnameng` varchar(250) NOT NULL,
  `deb` double NOT NULL,
  `cre` double NOT NULL,
  `traby` int(11) NOT NULL,
  `nar` varchar(200) NOT NULL,
  `casdat` date NOT NULL,
  `idnum` int(11) NOT NULL AUTO_INCREMENT,
  `vounum` varchar(200) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `bracod` varchar(200) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=238 ;

-- --------------------------------------------------------

--
-- Table structure for table `editpigmyaccountposting`
--

CREATE TABLE IF NOT EXISTS `editpigmyaccountposting` (
  `agenum` int(100) NOT NULL,
  `accnum` int(100) NOT NULL,
  `typofpig` varchar(250) NOT NULL,
  `credit` double NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `traby` int(10) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `tradat` date NOT NULL,
  `debit` double NOT NULL,
  `idnum` int(200) NOT NULL AUTO_INCREMENT,
  `bracod` varchar(100) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `editpigmyagentcommision`
--

CREATE TABLE IF NOT EXISTS `editpigmyagentcommision` (
  `agenum` int(100) NOT NULL,
  `tradat` date NOT NULL,
  `nar` varchar(100) NOT NULL,
  `traby` int(5) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `frodat` date NOT NULL,
  `todat` date NOT NULL,
  `colamo` double NOT NULL,
  `comamo` double NOT NULL,
  `colper` double NOT NULL,
  `typofpig` varchar(250) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `idno` int(200) NOT NULL AUTO_INCREMENT,
  `chenum` varchar(200) NOT NULL,
  `trato` varchar(250) NOT NULL,
  `traaccnum` int(150) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `editpigmyagentposting`
--

CREATE TABLE IF NOT EXISTS `editpigmyagentposting` (
  `agenum` int(100) NOT NULL,
  `tradat` date NOT NULL,
  `debit` double NOT NULL,
  `credit` double NOT NULL,
  `nar` varchar(100) NOT NULL,
  `traby` int(10) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `typofpig` varchar(250) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `idno` int(200) NOT NULL AUTO_INCREMENT,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=72 ;

-- --------------------------------------------------------

--
-- Table structure for table `editpigmydepositeoffer`
--

CREATE TABLE IF NOT EXISTS `editpigmydepositeoffer` (
  `pigdepeng` varchar(250) NOT NULL,
  `offnameng` varchar(250) NOT NULL,
  `offnamkan` varchar(250) NOT NULL,
  `extint` double NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `editrdagentcommision`
--

CREATE TABLE IF NOT EXISTS `editrdagentcommision` (
  `agenum` int(100) NOT NULL,
  `tradat` date NOT NULL,
  `nar` varchar(100) NOT NULL,
  `traby` int(5) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `frodat` date NOT NULL,
  `todat` date NOT NULL,
  `colamo` double NOT NULL,
  `comamo` double NOT NULL,
  `colper` double NOT NULL,
  `typofrd` varchar(250) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `idno` int(200) NOT NULL AUTO_INCREMENT,
  `chenum` varchar(200) NOT NULL,
  `trato` varchar(250) NOT NULL,
  `traaccnum` int(100) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `editrddeposit`
--

CREATE TABLE IF NOT EXISTS `editrddeposit` (
  `typofrd` varchar(250) NOT NULL,
  `accnum` int(100) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `tradat` date NOT NULL,
  `idnum` int(200) NOT NULL AUTO_INCREMENT,
  `credit` double NOT NULL,
  `enddat` date NOT NULL,
  `nar` varchar(100) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `agenum` int(100) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `traby` int(5) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `editrddepositeoffer`
--

CREATE TABLE IF NOT EXISTS `editrddepositeoffer` (
  `rddepeng` varchar(250) NOT NULL,
  `offnameng` varchar(250) NOT NULL,
  `offnamkan` varchar(250) NOT NULL,
  `extint` double NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `editsbtra`
--

CREATE TABLE IF NOT EXISTS `editsbtra` (
  `typofsb` varchar(250) NOT NULL,
  `accnum` int(11) NOT NULL,
  `debit` double NOT NULL,
  `credit` double NOT NULL,
  `traby` int(11) NOT NULL,
  `nar` varchar(200) NOT NULL,
  `dat` date NOT NULL,
  `idnum` int(11) NOT NULL AUTO_INCREMENT,
  `vounum` varchar(150) NOT NULL,
  `chenum` varchar(150) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `bracod` varchar(150) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=1661 ;

-- --------------------------------------------------------

--
-- Table structure for table `editsharetran`
--

CREATE TABLE IF NOT EXISTS `editsharetran` (
  `dat` date NOT NULL,
  `shanam` varchar(250) NOT NULL,
  `shanum` int(11) NOT NULL,
  `debcre` int(11) NOT NULL,
  `traby` int(11) NOT NULL,
  `chenum` varchar(150) NOT NULL,
  `trato` varchar(250) NOT NULL,
  `traaccnum` int(11) NOT NULL,
  `facval` double NOT NULL,
  `numofsha` double NOT NULL,
  `entfee` double NOT NULL,
  `sercha` double NOT NULL,
  `mis` double NOT NULL,
  `nar` varchar(200) NOT NULL,
  `idnum` int(11) NOT NULL AUTO_INCREMENT,
  `vounum` varchar(250) NOT NULL,
  `creusenam` varchar(200) NOT NULL,
  `shafro` double NOT NULL,
  `shato` double NOT NULL,
  `bracod` varchar(200) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=113 ;

-- --------------------------------------------------------

--
-- Table structure for table `edittermdepositeoffer`
--

CREATE TABLE IF NOT EXISTS `edittermdepositeoffer` (
  `selterdepeng` varchar(250) NOT NULL,
  `offnameng` varchar(250) NOT NULL,
  `offnamkan` varchar(250) NOT NULL,
  `extint` double NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `edidat` date NOT NULL,
  `ediusenam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `fdinterestreport`
--

CREATE TABLE IF NOT EXISTS `fdinterestreport` (
  `accnum` int(250) NOT NULL,
  `cernum` varchar(250) NOT NULL,
  `proamo` double(15,2) NOT NULL,
  `intamo` double(15,2) NOT NULL,
  `oldamo` double(15,2) NOT NULL,
  `bracod` varchar(250) NOT NULL,
  `idno` int(250) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `fdprovision`
--

CREATE TABLE IF NOT EXISTS `fdprovision` (
  `typoffd` varchar(250) NOT NULL,
  `accnum` int(100) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `prodat` date NOT NULL,
  `proamo` double NOT NULL,
  `intamo` double NOT NULL,
  `oldamo` double NOT NULL,
  `idnum` int(100) NOT NULL AUTO_INCREMENT,
  `creusenam` varchar(250) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3949 ;

-- --------------------------------------------------------

--
-- Table structure for table `filelist`
--

CREATE TABLE IF NOT EXISTS `filelist` (
  `slno` int(5) NOT NULL,
  `filename` varchar(250) NOT NULL,
  `target` varchar(250) NOT NULL,
  `menuname` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `fixeddepositeoffer`
--

CREATE TABLE IF NOT EXISTS `fixeddepositeoffer` (
  `fixdepnameng` varchar(250) NOT NULL,
  `offnameng` varchar(250) NOT NULL,
  `offnamkan` varchar(250) NOT NULL,
  `extint` double NOT NULL,
  `bracod` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `fledgegold`
--

CREATE TABLE IF NOT EXISTS `fledgegold` (
  `typofloa` varchar(250) NOT NULL,
  `loanum` int(100) NOT NULL,
  `ownnam` varchar(250) NOT NULL,
  `itenam` varchar(150) NOT NULL,
  `numofite` int(20) NOT NULL,
  `golwei` double NOT NULL,
  `kacwei` double NOT NULL,
  `netwei` double NOT NULL,
  `pergraval` double NOT NULL,
  `pacnum` varchar(100) NOT NULL,
  `valuator` varchar(250) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `fledgehouse`
--

CREATE TABLE IF NOT EXISTS `fledgehouse` (
  `typofloa` varchar(250) NOT NULL,
  `uttnum` varchar(150) NOT NULL,
  `loanum` int(100) NOT NULL,
  `ownnam` varchar(250) NOT NULL,
  `hounum` varchar(100) NOT NULL,
  `pla` varchar(200) NOT NULL,
  `typofcon` varchar(60) NOT NULL,
  `valuation` varchar(100) NOT NULL,
  `valuator` varchar(250) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `idno` int(250) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `fledgeland`
--

CREATE TABLE IF NOT EXISTS `fledgeland` (
  `typofloa` varchar(250) NOT NULL,
  `loanum` int(100) NOT NULL,
  `lanownnam` varchar(250) NOT NULL,
  `pla` varchar(150) NOT NULL,
  `uttnum` varchar(150) NOT NULL,
  `accr` int(100) NOT NULL,
  `gun` int(90) NOT NULL,
  `irrnonirr` int(15) NOT NULL,
  `cro` varchar(100) NOT NULL,
  `valuation` varchar(100) NOT NULL,
  `surnum` varchar(100) NOT NULL,
  `valuator` varchar(250) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `idno` int(250) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `fledgevehical`
--

CREATE TABLE IF NOT EXISTS `fledgevehical` (
  `typofloa` varchar(250) NOT NULL,
  `loanum` int(100) NOT NULL,
  `ownnam` varchar(250) NOT NULL,
  `pla` varchar(150) NOT NULL,
  `vehnam` varchar(150) NOT NULL,
  `modyer` varchar(50) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `shonam` varchar(150) NOT NULL,
  `usetyp` varchar(100) NOT NULL,
  `insnam` varchar(250) NOT NULL,
  `insamo` double NOT NULL,
  `insdat` date NOT NULL,
  `insduedat` date NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `generalledger`
--

CREATE TABLE IF NOT EXISTS `generalledger` (
  `head` varchar(200) NOT NULL,
  `heanameng` varchar(250) NOT NULL,
  `heanamkan` varchar(250) NOT NULL,
  `dat` date NOT NULL,
  `ob` double NOT NULL,
  `cr` double NOT NULL,
  `dr` double NOT NULL,
  `cb` double NOT NULL,
  `idnum` int(200) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4189 ;

-- --------------------------------------------------------

--
-- Table structure for table `golditem`
--

CREATE TABLE IF NOT EXISTS `golditem` (
  `itenam` varchar(200) NOT NULL,
  UNIQUE KEY `itenam` (`itenam`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `guardiandetail`
--

CREATE TABLE IF NOT EXISTS `guardiandetail` (
  `deptyp` varchar(250) NOT NULL,
  `agenum` int(11) NOT NULL,
  `accnum` int(11) NOT NULL,
  `guaid` int(11) NOT NULL,
  `relwitcus` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `incomeexpense`
--

CREATE TABLE IF NOT EXISTS `incomeexpense` (
  `heanameng` varchar(250) NOT NULL,
  `subnameng` varchar(250) NOT NULL,
  `traby` int(5) NOT NULL,
  `incom` double NOT NULL,
  `expence` double NOT NULL,
  `nar` varchar(100) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `idnum` int(100) NOT NULL AUTO_INCREMENT,
  `casdat` date NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=11499 ;

-- --------------------------------------------------------

--
-- Table structure for table `incomeexpensehead`
--

CREATE TABLE IF NOT EXISTS `incomeexpensehead` (
  `incexpheanameng` varchar(250) NOT NULL,
  `incexpheanamkan` varchar(250) NOT NULL,
  `bracod` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `incomeexpensesubhead`
--

CREATE TABLE IF NOT EXISTS `incomeexpensesubhead` (
  `heanameng` varchar(250) NOT NULL,
  `incexpsubnameng` varchar(250) NOT NULL,
  `incexpsubnamkan` varchar(250) NOT NULL,
  `bracod` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `installmentloan`
--

CREATE TABLE IF NOT EXISTS `installmentloan` (
  `typofloa` varchar(250) NOT NULL,
  `loanum` int(100) NOT NULL,
  `loadat` date NOT NULL,
  `cusid` int(100) NOT NULL,
  `sur1` int(100) NOT NULL,
  `sur2` int(100) NOT NULL,
  `sur3` int(100) NOT NULL,
  `dirnam` varchar(250) NOT NULL,
  `sanamo` double NOT NULL,
  `noofins` int(20) NOT NULL,
  `clodat` date NOT NULL,
  `insamo` double NOT NULL,
  `instyp` int(10) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `noofgap` int(10) NOT NULL DEFAULT '0',
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=13941 ;

-- --------------------------------------------------------

--
-- Table structure for table `instalment_loan_tran`
--

CREATE TABLE IF NOT EXISTS `instalment_loan_tran` (
  `typofloa` varchar(250) NOT NULL,
  `loanum` int(100) NOT NULL,
  `casdat` date NOT NULL,
  `intdat` date NOT NULL,
  `duedat` date NOT NULL,
  `witamt` double NOT NULL,
  `loapaid` double NOT NULL,
  `intpaid` double NOT NULL,
  `panintpaid` double NOT NULL,
  `misc` double NOT NULL,
  `intper` double NOT NULL,
  `panintper` double NOT NULL,
  `nar` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `traby` int(5) NOT NULL,
  `idnum` int(60) NOT NULL AUTO_INCREMENT,
  `bracod` varchar(100) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `trato` varchar(250) NOT NULL DEFAULT '0',
  `traaccnum` int(150) NOT NULL DEFAULT '0',
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=31671 ;

-- --------------------------------------------------------

--
-- Table structure for table `jointcustomer`
--

CREATE TABLE IF NOT EXISTS `jointcustomer` (
  `cusid` int(100) NOT NULL,
  `cusnam` varchar(250) NOT NULL,
  `mobnum` varchar(30) NOT NULL,
  `gen` int(5) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitcus` varchar(100) NOT NULL,
  `des` varchar(150) NOT NULL,
  `aut` int(20) NOT NULL,
  `bracod` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `jointfd`
--

CREATE TABLE IF NOT EXISTS `jointfd` (
  `typoffd` varchar(250) NOT NULL,
  `accnum` int(100) NOT NULL,
  `cusid` int(100) NOT NULL,
  `gurnam` varchar(250) NOT NULL,
  `relwitgur` varchar(100) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitnom` varchar(100) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `bracod` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `jointsb`
--

CREATE TABLE IF NOT EXISTS `jointsb` (
  `typofsb` varchar(250) NOT NULL,
  `accnum` int(100) NOT NULL,
  `cusid` int(100) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitcus` varchar(100) NOT NULL,
  `bracod` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `jointterm`
--

CREATE TABLE IF NOT EXISTS `jointterm` (
  `typofterm` varchar(250) NOT NULL,
  `accnum` int(100) NOT NULL,
  `cusid` int(100) NOT NULL,
  `gurnam` varchar(250) NOT NULL,
  `relwitgur` varchar(100) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitnom` varchar(100) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `bracod` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `lang`
--

CREATE TABLE IF NOT EXISTS `lang` (
  `lang` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `loanmaster`
--

CREATE TABLE IF NOT EXISTS `loanmaster` (
  `typofloa` varchar(250) NOT NULL,
  `loanameng` varchar(250) NOT NULL,
  `loanamkan` varchar(250) NOT NULL,
  `loaint` double NOT NULL,
  `panint` double NOT NULL,
  `mis` double NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=13 ;

-- --------------------------------------------------------

--
-- Table structure for table `log_counter`
--

CREATE TABLE IF NOT EXISTS `log_counter` (
  `countval` int(11) NOT NULL,
  `bracod` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

-- --------------------------------------------------------

--
-- Table structure for table `lonee`
--

CREATE TABLE IF NOT EXISTS `lonee` (
  `slno` int(150) NOT NULL,
  `nam` varchar(150) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `address` int(150) NOT NULL,
  `age` int(40) NOT NULL,
  `idnum` int(150) NOT NULL,
  `joidat` varchar(60) NOT NULL,
  `gen` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `cas` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `maincashbook`
--

CREATE TABLE IF NOT EXISTS `maincashbook` (
  `heading` varchar(250) NOT NULL,
  `heanameng` varchar(250) NOT NULL,
  `heanamkan` varchar(250) NOT NULL,
  `noofacc` int(50) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `accnum` varchar(100) NOT NULL,
  `cusnameng` varchar(250) NOT NULL,
  `cusnamkan` varchar(250) NOT NULL,
  `cascre` double NOT NULL,
  `concre` double NOT NULL,
  `cretot` double NOT NULL,
  `casdeb` double NOT NULL,
  `condeb` double NOT NULL,
  `debtot` double NOT NULL,
  `subnameng` varchar(250) NOT NULL,
  `subnamkan` varchar(250) NOT NULL,
  `idno` int(200) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=64194 ;

-- --------------------------------------------------------

--
-- Table structure for table `marksheet`
--

CREATE TABLE IF NOT EXISTS `marksheet` (
  `name` varchar(100) NOT NULL,
  `test1` double NOT NULL,
  `test2` double NOT NULL,
  `test3` double NOT NULL,
  `total` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `masterdirector`
--

CREATE TABLE IF NOT EXISTS `masterdirector` (
  `dirnamkan` varchar(250) NOT NULL,
  `dirnameng` varchar(250) NOT NULL,
  `des` varchar(150) NOT NULL,
  `stadat` date NOT NULL,
  `enddat` date NOT NULL,
  `mobnum` varchar(30) NOT NULL,
  `addr` varchar(250) NOT NULL,
  `status` varchar(20) DEFAULT NULL,
  `bracod` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `masterfd`
--

CREATE TABLE IF NOT EXISTS `masterfd` (
  `fixdepnameng` varchar(250) NOT NULL,
  `fixdepnamkan` varchar(250) NOT NULL,
  `datofint` date NOT NULL,
  `matyea` int(50) NOT NULL,
  `matday` int(100) NOT NULL,
  `interest` double NOT NULL,
  `prematded` double NOT NULL,
  `loaondep` double NOT NULL,
  `intonloa` double NOT NULL,
  `sbintaftday` int(100) NOT NULL,
  `sbint` double NOT NULL,
  `dupcerfee` double NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `idno` int(200) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

-- --------------------------------------------------------

--
-- Table structure for table `masterhead`
--

CREATE TABLE IF NOT EXISTS `masterhead` (
  `idno` int(100) NOT NULL AUTO_INCREMENT,
  `heanameng` varchar(250) NOT NULL,
  `heanamkan` varchar(250) NOT NULL,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=12 ;

-- --------------------------------------------------------

--
-- Table structure for table `masterpigmy`
--

CREATE TABLE IF NOT EXISTS `masterpigmy` (
  `pigdepeng` varchar(250) NOT NULL,
  `pigdepkan` varchar(250) NOT NULL,
  `matday` int(100) NOT NULL,
  `interest` double NOT NULL,
  `dedbefday` int(100) NOT NULL,
  `dedint` double NOT NULL,
  `mis` double NOT NULL,
  `loaper` double NOT NULL,
  `loaint` double NOT NULL,
  `panint` double NOT NULL,
  `bracod` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `masterrd`
--

CREATE TABLE IF NOT EXISTS `masterrd` (
  `rddepeng` varchar(250) NOT NULL,
  `rddepkan` varchar(250) NOT NULL,
  `fromon` int(100) NOT NULL,
  `tomon` int(100) NOT NULL,
  `interest` double NOT NULL,
  `dedint` double NOT NULL,
  `loaper` double NOT NULL,
  `loaint` double NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `mis` double NOT NULL,
  `panint` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `masterrdinterest`
--

CREATE TABLE IF NOT EXISTS `masterrdinterest` (
  `typofrd` varchar(250) NOT NULL,
  `dat` date NOT NULL,
  `fromon` int(100) NOT NULL,
  `tomon` int(100) NOT NULL,
  `interest` double NOT NULL,
  `bracod` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `mastersb`
--

CREATE TABLE IF NOT EXISTS `mastersb` (
  `deptypeng` varchar(250) NOT NULL,
  `deptypkan` varchar(250) NOT NULL,
  `pasfee` double NOT NULL,
  `entfee` double NOT NULL,
  `mis` double NOT NULL,
  `duppasfee` double NOT NULL,
  `cheissfee` double NOT NULL,
  `minbalwitche` double NOT NULL,
  `minbalche` double NOT NULL,
  `mintraamo` double NOT NULL,
  `maxtraamo` double NOT NULL,
  `noofrow` int(50) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `IDNO` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`IDNO`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

-- --------------------------------------------------------

--
-- Table structure for table `mastershare`
--

CREATE TABLE IF NOT EXISTS `mastershare` (
  `shanameng` varchar(250) NOT NULL,
  `shanamkan` varchar(250) NOT NULL,
  `shastanum` int(100) NOT NULL,
  `shaendnum` int(100) NOT NULL,
  `memstanum` int(100) NOT NULL,
  `memendnum` int(100) NOT NULL,
  `facval` double NOT NULL,
  `entfee` double NOT NULL,
  `sercha` double NOT NULL,
  `mis` double NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `IDNO` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`IDNO`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6 ;

-- --------------------------------------------------------

--
-- Table structure for table `mastertermdeposite`
--

CREATE TABLE IF NOT EXISTS `mastertermdeposite` (
  `terdepnameng` varchar(250) NOT NULL,
  `terdepnamkan` varchar(250) NOT NULL,
  `prematded` double NOT NULL,
  `loaondep` double NOT NULL,
  `intonloa` double NOT NULL,
  `panint` double NOT NULL,
  `sbintaftday` int(11) NOT NULL,
  `sbint` double NOT NULL,
  `dupcerfee` double NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

-- --------------------------------------------------------

--
-- Table structure for table `mistransaction`
--

CREATE TABLE IF NOT EXISTS `mistransaction` (
  `typofterm` varchar(250) NOT NULL,
  `casdat` date NOT NULL,
  `accnum` int(100) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `stadat` date NOT NULL,
  `enddat` date NOT NULL,
  `traby` int(5) NOT NULL,
  `trato` varchar(50) NOT NULL,
  `traamo` double NOT NULL,
  `idno` int(200) NOT NULL AUTO_INCREMENT,
  `traaccnum` int(80) NOT NULL,
  `nar` varchar(100) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=1367 ;

-- --------------------------------------------------------

--
-- Table structure for table `ncl_report`
--

CREATE TABLE IF NOT EXISTS `ncl_report` (
  `loanum` int(150) NOT NULL,
  `sanamo` double NOT NULL,
  `loapaid` double NOT NULL,
  `balamo` double NOT NULL,
  `uttnum` double NOT NULL,
  `accr` double NOT NULL,
  `gun` double NOT NULL,
  `cro` double NOT NULL,
  `valuation` double NOT NULL,
  `surnum` double NOT NULL,
  `landpla` varchar(250) NOT NULL,
  `cusid` int(150) NOT NULL,
  `cusnameng` varchar(250) NOT NULL,
  `cusnamkan` varchar(250) NOT NULL,
  `pla` varchar(250) NOT NULL,
  `cas` varchar(250) NOT NULL,
  `pri` varchar(250) NOT NULL,
  `mobnum` int(20) NOT NULL,
  `gender` varchar(250) NOT NULL,
  `shatyp` varchar(250) NOT NULL,
  `shanum` varchar(250) NOT NULL,
  `shabal` varchar(250) NOT NULL,
  `sbtyp` varchar(250) NOT NULL,
  `sbnum` varchar(250) NOT NULL,
  `palkan` varchar(250) NOT NULL,
  `caskan` varchar(250) NOT NULL,
  `prikan` varchar(250) NOT NULL,
  `dccaccnum` varchar(250) NOT NULL,
  `pancarnum` varchar(250) NOT NULL,
  `aadcarnum` varchar(250) NOT NULL,
  `ratcarnum` varchar(250) NOT NULL,
  `shatypkan` varchar(250) NOT NULL,
  `sbtypkan` varchar(250) NOT NULL,
  `idno` int(250) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=39376 ;

-- --------------------------------------------------------

--
-- Table structure for table `new`
--

CREATE TABLE IF NOT EXISTS `new` (
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `newshare`
--

CREATE TABLE IF NOT EXISTS `newshare` (
  `selsha` varchar(250) NOT NULL,
  `shanum` int(100) NOT NULL,
  `shadat` date NOT NULL,
  `cusid` int(100) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitcus` varchar(100) NOT NULL,
  `clodat` date NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=8484 ;

-- --------------------------------------------------------

--
-- Table structure for table `noninstallmentloan`
--

CREATE TABLE IF NOT EXISTS `noninstallmentloan` (
  `typofloa` varchar(250) NOT NULL,
  `loanum` int(100) NOT NULL,
  `loadat` date NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `cusid` int(100) NOT NULL,
  `sur1` int(100) NOT NULL,
  `sur2` int(100) NOT NULL,
  `sur3` int(100) NOT NULL,
  `dirnam` varchar(250) NOT NULL,
  `sanloa` double NOT NULL,
  `clodat` date NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6878 ;

-- --------------------------------------------------------

--
-- Table structure for table `noninstalment_loan_tran`
--

CREATE TABLE IF NOT EXISTS `noninstalment_loan_tran` (
  `typofloa` varchar(250) NOT NULL,
  `loanum` int(250) NOT NULL,
  `casdat` date NOT NULL,
  `intdat` date NOT NULL,
  `duedat` date NOT NULL,
  `witamt` double NOT NULL,
  `loapaid` double NOT NULL,
  `intpaid` double NOT NULL,
  `panintpaid` double NOT NULL,
  `misc` double NOT NULL,
  `panintper` double NOT NULL,
  `nar` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `traby` int(5) NOT NULL,
  `idnum` int(200) NOT NULL AUTO_INCREMENT,
  `bracod` varchar(100) NOT NULL,
  `intper` double NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `trato` varchar(250) NOT NULL,
  `traaccnum` int(150) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=43791 ;

-- --------------------------------------------------------

--
-- Table structure for table `nonlonee`
--

CREATE TABLE IF NOT EXISTS `nonlonee` (
  `slno` int(150) NOT NULL,
  `nam` varchar(150) NOT NULL,
  `address` int(150) NOT NULL,
  `age` int(60) NOT NULL,
  `idnum` int(150) NOT NULL,
  `joidat` varchar(50) NOT NULL,
  `gen` varchar(40) NOT NULL,
  `cas` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `npa_report`
--

CREATE TABLE IF NOT EXISTS `npa_report` (
  `loanum` int(11) NOT NULL,
  `days` int(10) NOT NULL,
  `oneyea` double(15,2) NOT NULL,
  `twoyea` double(15,2) NOT NULL,
  `thryea` double(15,2) NOT NULL,
  `fouyea` double(15,2) NOT NULL,
  `fiveyea` double(15,2) NOT NULL,
  `fivyeaonwor` double(15,2) NOT NULL,
  `cusid` int(11) NOT NULL,
  `cusnameng` varchar(250) NOT NULL,
  `cusnamkan` varchar(250) NOT NULL,
  `pla` varchar(250) NOT NULL,
  `cas` varchar(250) NOT NULL,
  `pri` varchar(250) NOT NULL,
  `mobnum` varchar(15) NOT NULL,
  `addr1` varchar(250) NOT NULL,
  `addr2` varchar(250) NOT NULL,
  `addr3` varchar(250) NOT NULL,
  `kaddr1` varchar(250) NOT NULL,
  `kaddr2` varchar(250) NOT NULL,
  `kaddr3` varchar(250) NOT NULL,
  `palkan` varchar(250) NOT NULL,
  `caskan` varchar(250) NOT NULL,
  `prikan` varchar(250) NOT NULL,
  `occ` varchar(250) NOT NULL,
  `occkan` varchar(250) NOT NULL,
  `qua` varchar(250) NOT NULL,
  `quakan` varchar(250) NOT NULL,
  `dccaccnum` varchar(100) NOT NULL,
  `pancarnum` varchar(100) NOT NULL,
  `aadcarnum` varchar(100) NOT NULL,
  `ratcarnum` varchar(100) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitcus` varchar(250) NOT NULL,
  `intnam` varchar(250) NOT NULL,
  `intnamkan` varchar(250) NOT NULL,
  `dirnam` varchar(250) NOT NULL,
  `dirnamkan` varchar(250) NOT NULL,
  `idno` int(100) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `occupation`
--

CREATE TABLE IF NOT EXISTS `occupation` (
  `occeng` varchar(250) NOT NULL,
  `occkan` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `openingbalance`
--

CREATE TABLE IF NOT EXISTS `openingbalance` (
  `heanam` varchar(250) NOT NULL,
  `credit` double NOT NULL,
  `debit` double NOT NULL,
  `idno` int(200) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=39718 ;

-- --------------------------------------------------------

--
-- Table structure for table `otherstransaction`
--

CREATE TABLE IF NOT EXISTS `otherstransaction` (
  `heanameng` varchar(250) NOT NULL,
  `subnameng` varchar(250) NOT NULL,
  `accnameng` varchar(250) NOT NULL,
  `deb` double NOT NULL,
  `cre` double NOT NULL,
  `traby` int(5) NOT NULL,
  `nar` varchar(100) NOT NULL,
  `casdat` date NOT NULL,
  `idnum` int(200) NOT NULL AUTO_INCREMENT,
  `vounum` varchar(100) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=7974 ;

-- --------------------------------------------------------

--
-- Table structure for table `otp_list`
--

CREATE TABLE IF NOT EXISTS `otp_list` (
  `username` varchar(250) NOT NULL,
  `otp` varchar(200) CHARACTER SET latin1 COLLATE latin1_general_cs NOT NULL,
  `bracod` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `passing_officer`
--

CREATE TABLE IF NOT EXISTS `passing_officer` (
  `vounum` varchar(250) NOT NULL,
  `casdat` date NOT NULL,
  `intdat` date NOT NULL,
  `duedat` date NOT NULL,
  `prodat` date NOT NULL,
  `heanam` varchar(250) NOT NULL,
  `agenum` int(11) NOT NULL,
  `accnum` int(11) NOT NULL,
  `cernum` varchar(150) NOT NULL,
  `credit` double NOT NULL,
  `debit` double NOT NULL,
  `traby` int(11) NOT NULL,
  `chenum` varchar(150) NOT NULL,
  `entfee` double NOT NULL,
  `sercha` double NOT NULL,
  `misc` double NOT NULL,
  `intamt` double NOT NULL,
  `panamt` double NOT NULL,
  `sbintamt` double NOT NULL,
  `misamt` double NOT NULL,
  `comamt` double NOT NULL,
  `matamt` double NOT NULL,
  `sbday` int(11) NOT NULL,
  `intper` double NOT NULL,
  `panper` double NOT NULL,
  `extper` double NOT NULL,
  `comper` double NOT NULL,
  `sbper` double NOT NULL,
  `recidno` int(11) NOT NULL,
  `heaidno` int(11) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `passing_officer_date`
--

CREATE TABLE IF NOT EXISTS `passing_officer_date` (
  `dat` date NOT NULL,
  `bcod` varchar(200) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `pigmyaccountposting`
--

CREATE TABLE IF NOT EXISTS `pigmyaccountposting` (
  `agenum` int(100) NOT NULL,
  `accnum` int(100) NOT NULL,
  `typofpig` varchar(250) NOT NULL,
  `credit` double NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `traby` int(10) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `tradat` date NOT NULL,
  `debit` double NOT NULL,
  `idnum` int(200) NOT NULL AUTO_INCREMENT,
  `bracod` varchar(100) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `pigmyagentcommision`
--

CREATE TABLE IF NOT EXISTS `pigmyagentcommision` (
  `agenum` int(100) NOT NULL,
  `tradat` date NOT NULL,
  `nar` varchar(100) NOT NULL,
  `traby` int(5) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `frodat` date NOT NULL,
  `todat` date NOT NULL,
  `colamo` double NOT NULL,
  `comamo` double NOT NULL,
  `colper` double NOT NULL,
  `typofpig` varchar(250) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `idno` int(200) NOT NULL AUTO_INCREMENT,
  `chenum` varchar(200) NOT NULL,
  `trato` varchar(250) NOT NULL,
  `traaccnum` int(150) NOT NULL,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `pigmyagentposting`
--

CREATE TABLE IF NOT EXISTS `pigmyagentposting` (
  `agenum` int(100) NOT NULL,
  `tradat` date NOT NULL,
  `debit` double NOT NULL,
  `credit` double NOT NULL,
  `nar` varchar(100) NOT NULL,
  `traby` int(10) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `typofpig` varchar(250) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `idno` int(200) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=7033 ;

-- --------------------------------------------------------

--
-- Table structure for table `pigmydepositeoffer`
--

CREATE TABLE IF NOT EXISTS `pigmydepositeoffer` (
  `pigdepeng` varchar(250) NOT NULL,
  `offnameng` varchar(250) NOT NULL,
  `offnamkan` varchar(250) NOT NULL,
  `extint` double NOT NULL,
  `bracod` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `place`
--

CREATE TABLE IF NOT EXISTS `place` (
  `plaeng` varchar(250) NOT NULL,
  `plakan` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `priority`
--

CREATE TABLE IF NOT EXISTS `priority` (
  `prieng` varchar(250) NOT NULL,
  `prikan` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `profitloss`
--

CREATE TABLE IF NOT EXISTS `profitloss` (
  `heanameng` varchar(250) NOT NULL,
  `heanamkan` varchar(250) NOT NULL,
  `credit` double NOT NULL,
  `debit` double NOT NULL,
  `idnum` int(200) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6264 ;

-- --------------------------------------------------------

--
-- Table structure for table `profitorloss_tran`
--

CREATE TABLE IF NOT EXISTS `profitorloss_tran` (
  `casdat` date NOT NULL,
  `heanam` varchar(250) NOT NULL,
  `credit` double NOT NULL,
  `debit` double NOT NULL,
  `bracod` varchar(150) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `qualification`
--

CREATE TABLE IF NOT EXISTS `qualification` (
  `quaeng` varchar(250) NOT NULL,
  `quakan` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `rdagentcommision`
--

CREATE TABLE IF NOT EXISTS `rdagentcommision` (
  `agenum` int(100) NOT NULL,
  `tradat` date NOT NULL,
  `nar` varchar(100) NOT NULL,
  `traby` int(5) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `frodat` date NOT NULL,
  `todat` date NOT NULL,
  `colamo` double NOT NULL,
  `comamo` double NOT NULL,
  `colper` double NOT NULL,
  `typofrd` varchar(250) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `idno` int(200) NOT NULL AUTO_INCREMENT,
  `chenum` varchar(150) NOT NULL,
  `trato` varchar(200) NOT NULL,
  `traaccnum` int(100) NOT NULL,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `rddeposit`
--

CREATE TABLE IF NOT EXISTS `rddeposit` (
  `typofrd` varchar(250) NOT NULL,
  `accnum` int(100) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `tradat` date NOT NULL,
  `idnum` int(200) NOT NULL AUTO_INCREMENT,
  `credit` double NOT NULL,
  `enddat` date NOT NULL,
  `nar` varchar(100) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `agenum` int(100) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `traby` int(5) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `rddepositeoffer`
--

CREATE TABLE IF NOT EXISTS `rddepositeoffer` (
  `rddepeng` varchar(250) NOT NULL,
  `offnameng` varchar(250) NOT NULL,
  `offnamkan` varchar(250) NOT NULL,
  `extint` double NOT NULL,
  `bracod` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `receiptpayment`
--

CREATE TABLE IF NOT EXISTS `receiptpayment` (
  `heanameng` varchar(250) NOT NULL,
  `heanamkan` varchar(250) NOT NULL,
  `totcr` double NOT NULL,
  `totdr` double NOT NULL,
  `idnum` int(200) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2927 ;

-- --------------------------------------------------------

--
-- Table structure for table `report_heads`
--

CREATE TABLE IF NOT EXISTS `report_heads` (
  `idno` int(11) NOT NULL,
  `engnam` varchar(250) NOT NULL,
  `kannam` varchar(250) NOT NULL,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `report_others`
--

CREATE TABLE IF NOT EXISTS `report_others` (
  `heanam` varchar(250) NOT NULL,
  `subnam` varchar(250) NOT NULL,
  `accnam` varchar(250) NOT NULL,
  `deb` double NOT NULL,
  `cre` double NOT NULL,
  `nar` varchar(100) NOT NULL,
  `casdat` date NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `debcon` double NOT NULL,
  `oldcrdr` double NOT NULL,
  `crecon` double NOT NULL,
  `newcrdr` double NOT NULL,
  `subnamkan` varchar(250) NOT NULL,
  `accnamkan` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `sbbalncetable`
--

CREATE TABLE IF NOT EXISTS `sbbalncetable` (
  `accno` int(11) NOT NULL,
  `ob` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `sbdayint`
--

CREATE TABLE IF NOT EXISTS `sbdayint` (
  `accnum` int(11) NOT NULL,
  `dat` date NOT NULL,
  `ob` double(15,2) NOT NULL,
  `idno` int(250) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `sbdayintreport`
--

CREATE TABLE IF NOT EXISTS `sbdayintreport` (
  `accnum` int(250) NOT NULL,
  `intamo` double(15,2) NOT NULL,
  `bracod` varchar(250) NOT NULL,
  `idno` int(250) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=67072 ;

-- --------------------------------------------------------

--
-- Table structure for table `sbinterest`
--

CREATE TABLE IF NOT EXISTS `sbinterest` (
  `typofsb` varchar(250) NOT NULL,
  `dat` date NOT NULL,
  `amo` double NOT NULL,
  `bracod` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

-- --------------------------------------------------------

--
-- Table structure for table `sbtra`
--

CREATE TABLE IF NOT EXISTS `sbtra` (
  `typofsb` varchar(250) NOT NULL,
  `accnum` int(100) NOT NULL,
  `debit` double NOT NULL,
  `credit` double NOT NULL,
  `traby` int(5) NOT NULL,
  `nar` varchar(100) NOT NULL,
  `dat` date NOT NULL,
  `idnum` int(200) NOT NULL AUTO_INCREMENT,
  `vounum` varchar(100) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=115789 ;

-- --------------------------------------------------------

--
-- Table structure for table `sbtratable`
--

CREATE TABLE IF NOT EXISTS `sbtratable` (
  `accno` int(11) NOT NULL,
  `tradat` date NOT NULL,
  `credit` double NOT NULL,
  `debit` double NOT NULL,
  `bal` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `server_login`
--

CREATE TABLE IF NOT EXISTS `server_login` (
  `stadat` date NOT NULL,
  `bracod` varchar(250) NOT NULL,
  `status` int(11) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=1983 ;

-- --------------------------------------------------------

--
-- Table structure for table `server_user`
--

CREATE TABLE IF NOT EXISTS `server_user` (
  `username` varchar(250) NOT NULL,
  `password` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `sharetran`
--

CREATE TABLE IF NOT EXISTS `sharetran` (
  `dat` date NOT NULL,
  `shanam` varchar(250) NOT NULL,
  `shanum` int(100) NOT NULL,
  `debcre` int(10) NOT NULL,
  `traby` int(10) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `trato` varchar(100) NOT NULL,
  `traaccnum` int(50) NOT NULL,
  `facval` double NOT NULL,
  `numofsha` int(100) NOT NULL,
  `entfee` double NOT NULL,
  `sercha` double NOT NULL,
  `mis` double NOT NULL,
  `nar` varchar(100) NOT NULL,
  `idnum` int(11) NOT NULL AUTO_INCREMENT,
  `vounum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `shafro` int(100) NOT NULL,
  `shato` int(100) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=16275 ;

-- --------------------------------------------------------

--
-- Table structure for table `tablefontsize`
--

CREATE TABLE IF NOT EXISTS `tablefontsize` (
  `fontsize` int(250) NOT NULL,
  `bannameng` varchar(500) NOT NULL DEFAULT 'Set a Name',
  `bannamkan` varchar(500) NOT NULL DEFAULT 'Set a Name',
  `voutit` varchar(500) NOT NULL DEFAULT 'Set a Name',
  `idno` int(250) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=7 ;

-- --------------------------------------------------------

--
-- Table structure for table `temp_depositfdnew`
--

CREATE TABLE IF NOT EXISTS `temp_depositfdnew` (
  `casdat` date NOT NULL,
  `prodat` date NOT NULL,
  `accnum` int(100) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `cusid` int(100) NOT NULL,
  `guanam` varchar(250) NOT NULL,
  `relwitgua` varchar(100) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitcus` varchar(100) NOT NULL,
  `traby` int(10) NOT NULL,
  `offer` varchar(250) NOT NULL,
  `extintper` double NOT NULL,
  `depamo` double NOT NULL,
  `matdat` date NOT NULL,
  `intper` double NOT NULL,
  `matamo` double NOT NULL,
  `typoffd` varchar(250) NOT NULL,
  `opevounum` varchar(100) NOT NULL,
  `clovounum` varchar(100) NOT NULL,
  `opechenum` varchar(100) NOT NULL,
  `clochenum` varchar(100) NOT NULL,
  `witdat` date NOT NULL,
  `witamo` double NOT NULL,
  `wittraby` int(10) NOT NULL,
  `witintper` double NOT NULL,
  `witintamo` double NOT NULL,
  `witusenam` varchar(250) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `sbintamo` double NOT NULL,
  `nar` varchar(100) NOT NULL,
  `proamo` double NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `deptyp` int(10) NOT NULL,
  `joi` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT '0',
  `trato` varchar(250) NOT NULL DEFAULT '0',
  `traaccnum` int(100) NOT NULL DEFAULT '0',
  `cusnam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `temp_depositpigmynew`
--

CREATE TABLE IF NOT EXISTS `temp_depositpigmynew` (
  `typofpig` varchar(250) NOT NULL,
  `depdat` date NOT NULL,
  `agenum` int(100) NOT NULL,
  `cusid` int(100) NOT NULL,
  `accnum` int(100) NOT NULL,
  `macnam` varchar(250) NOT NULL,
  `clodat` date NOT NULL,
  `cloamo` double NOT NULL,
  `gurnam` varchar(250) NOT NULL,
  `relwitgur` varchar(100) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitcus` varchar(100) NOT NULL,
  `offer` varchar(250) NOT NULL,
  `matdat` date NOT NULL,
  `intamo` double NOT NULL,
  `comper` double NOT NULL,
  `comamo` double NOT NULL,
  `misc` double NOT NULL,
  `intper` double NOT NULL,
  `extintper` double NOT NULL,
  `witusenam` varchar(250) NOT NULL,
  `nar` varchar(100) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `traby` int(10) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `trato` varchar(250) NOT NULL DEFAULT '0',
  `traaccnum` int(11) NOT NULL DEFAULT '0',
  `cusnam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `temp_depositrdnew`
--

CREATE TABLE IF NOT EXISTS `temp_depositrdnew` (
  `typofrd` varchar(250) NOT NULL,
  `depdat` date NOT NULL,
  `agenum` int(100) NOT NULL,
  `cusid` int(100) NOT NULL,
  `accnum` int(100) NOT NULL,
  `macnam` varchar(250) NOT NULL,
  `clodat` date NOT NULL,
  `cloamo` double NOT NULL,
  `gurnam` varchar(250) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitcust` varchar(100) NOT NULL,
  `relwitgur` varchar(100) NOT NULL,
  `offer` varchar(250) NOT NULL,
  `matdat` date NOT NULL,
  `intamo` double NOT NULL,
  `intper` double NOT NULL,
  `extintper` double NOT NULL,
  `comper` double NOT NULL,
  `witusenam` varchar(250) NOT NULL,
  `comamo` double NOT NULL,
  `nar` varchar(50) NOT NULL,
  `misc` int(10) NOT NULL,
  `traby` int(5) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `instyp` int(5) NOT NULL,
  `insamo` double NOT NULL,
  `matamo` double NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `sta` int(5) NOT NULL,
  `wittraby` int(5) NOT NULL,
  `noofins` int(100) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `status` int(11) NOT NULL DEFAULT '0',
  `trato` varchar(250) NOT NULL DEFAULT '0',
  `traaccnum` int(100) NOT NULL DEFAULT '0',
  `cusnam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `temp_deposittermnew`
--

CREATE TABLE IF NOT EXISTS `temp_deposittermnew` (
  `casdat` date NOT NULL,
  `intdat` date NOT NULL,
  `accnum` int(100) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `cusid` int(100) NOT NULL,
  `gurnam` varchar(250) NOT NULL,
  `relwitgur` varchar(100) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitnom` varchar(100) NOT NULL,
  `traby` int(5) NOT NULL,
  `offer` varchar(250) NOT NULL,
  `extintper` varchar(25) NOT NULL,
  `depamo` double NOT NULL,
  `matdat` date NOT NULL,
  `intper` double NOT NULL,
  `matamo` double NOT NULL,
  `misamo` double NOT NULL,
  `typofterm` varchar(250) NOT NULL,
  `witdat` date NOT NULL,
  `witamo` double NOT NULL,
  `wittraby` int(5) NOT NULL,
  `witintper` double NOT NULL,
  `witintamo` double NOT NULL,
  `witusenam` varchar(250) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `deptyp` int(5) NOT NULL,
  `sbintamo` double NOT NULL,
  `nar` varchar(100) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `opechenum` varchar(100) NOT NULL,
  `clochenum` varchar(100) NOT NULL,
  `clovounum` varchar(100) NOT NULL,
  `opevounum` varchar(100) NOT NULL,
  `joi` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT '0',
  `trato` varchar(250) NOT NULL DEFAULT '0',
  `traaccnum` int(100) NOT NULL DEFAULT '0',
  `cusnam` varchar(250) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `temp_deposit_loan_tran`
--

CREATE TABLE IF NOT EXISTS `temp_deposit_loan_tran` (
  `typofloa` varchar(250) NOT NULL,
  `loanum` int(100) NOT NULL,
  `casdat` date NOT NULL,
  `intdat` date NOT NULL,
  `duedat` date NOT NULL,
  `witamt` double NOT NULL,
  `loapaid` double NOT NULL,
  `intpaid` double NOT NULL,
  `panintpaid` double NOT NULL,
  `misc` double NOT NULL,
  `intper` double NOT NULL,
  `panintper` double NOT NULL,
  `nar` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `traby` int(30) NOT NULL,
  `idnum` int(100) NOT NULL AUTO_INCREMENT,
  `bracod` varchar(100) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `trato` varchar(250) NOT NULL,
  `traaccnum` int(150) NOT NULL,
  `cusnam` varchar(250) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `temp_fdprovision`
--

CREATE TABLE IF NOT EXISTS `temp_fdprovision` (
  `typoffd` varchar(250) NOT NULL,
  `accnum` int(100) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `prodat` date NOT NULL,
  `proamo` double NOT NULL,
  `intamo` double NOT NULL,
  `oldamo` double NOT NULL,
  `idnum` int(100) NOT NULL AUTO_INCREMENT,
  `creusenam` varchar(250) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `record` varchar(50) NOT NULL DEFAULT '0',
  `cusnam` varchar(250) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `temp_instalment_loan_tran`
--

CREATE TABLE IF NOT EXISTS `temp_instalment_loan_tran` (
  `typofloa` varchar(250) NOT NULL,
  `loanum` int(100) NOT NULL,
  `casdat` date NOT NULL,
  `intdat` date NOT NULL,
  `duedat` date NOT NULL,
  `witamt` double NOT NULL,
  `loapaid` double NOT NULL,
  `intpaid` double NOT NULL,
  `panintpaid` double NOT NULL,
  `misc` double NOT NULL,
  `intper` double NOT NULL,
  `panintper` double NOT NULL,
  `nar` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `traby` int(5) NOT NULL,
  `idnum` int(60) NOT NULL AUTO_INCREMENT,
  `bracod` varchar(100) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `trato` varchar(250) NOT NULL,
  `traaccnum` int(150) NOT NULL,
  `cusnam` varchar(250) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `temp_jointfd`
--

CREATE TABLE IF NOT EXISTS `temp_jointfd` (
  `typoffd` varchar(250) NOT NULL,
  `accnum` int(100) NOT NULL,
  `cusid` int(100) NOT NULL,
  `gurnam` varchar(250) NOT NULL,
  `relwitgur` varchar(100) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitnom` varchar(100) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `cusnam` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `temp_jointterm`
--

CREATE TABLE IF NOT EXISTS `temp_jointterm` (
  `typofterm` varchar(250) NOT NULL,
  `accnum` int(100) NOT NULL,
  `cusid` int(100) NOT NULL,
  `gurnam` varchar(250) NOT NULL,
  `relwitgur` varchar(100) NOT NULL,
  `nomnam` varchar(250) NOT NULL,
  `relwitnom` varchar(100) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `cusnam` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `temp_mistransaction`
--

CREATE TABLE IF NOT EXISTS `temp_mistransaction` (
  `typofterm` varchar(250) NOT NULL,
  `casdat` date NOT NULL,
  `accnum` int(100) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `stadat` date NOT NULL,
  `enddat` date NOT NULL,
  `traby` int(5) NOT NULL,
  `trato` varchar(50) NOT NULL,
  `traamo` double NOT NULL,
  `idno` int(200) NOT NULL AUTO_INCREMENT,
  `traaccnum` int(80) NOT NULL,
  `nar` varchar(100) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `record` varchar(50) NOT NULL DEFAULT '0',
  `creusenam` varchar(250) NOT NULL,
  `cusnam` varchar(250) NOT NULL,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `temp_noninstalment_loan_tran`
--

CREATE TABLE IF NOT EXISTS `temp_noninstalment_loan_tran` (
  `typofloa` varchar(250) NOT NULL,
  `loanum` int(100) NOT NULL,
  `casdat` date NOT NULL,
  `intdat` date NOT NULL,
  `duedat` date NOT NULL,
  `witamt` double NOT NULL,
  `loapaid` double NOT NULL,
  `intpaid` double NOT NULL,
  `panintpaid` double NOT NULL,
  `misc` double NOT NULL,
  `panintper` double NOT NULL,
  `nar` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `traby` int(5) NOT NULL,
  `idnum` int(200) NOT NULL AUTO_INCREMENT,
  `bracod` varchar(100) NOT NULL,
  `intper` double NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `trato` varchar(250) NOT NULL,
  `traaccnum` int(150) NOT NULL,
  `cusnam` varchar(250) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `temp_pigmyaccountposting`
--

CREATE TABLE IF NOT EXISTS `temp_pigmyaccountposting` (
  `agenum` int(100) NOT NULL,
  `accnum` int(100) NOT NULL,
  `typofpig` varchar(250) NOT NULL,
  `credit` double NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `traby` int(10) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `tradat` date NOT NULL,
  `debit` double NOT NULL,
  `idnum` int(200) NOT NULL AUTO_INCREMENT,
  `bracod` varchar(100) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `cusnam` varchar(250) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `temp_pigmyagentcommision`
--

CREATE TABLE IF NOT EXISTS `temp_pigmyagentcommision` (
  `agenum` int(100) NOT NULL,
  `tradat` date NOT NULL,
  `nar` varchar(100) NOT NULL,
  `traby` int(5) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `frodat` date NOT NULL,
  `todat` date NOT NULL,
  `colamo` double NOT NULL,
  `comamo` double NOT NULL,
  `colper` double NOT NULL,
  `typofpig` varchar(250) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `idno` int(200) NOT NULL AUTO_INCREMENT,
  `chenum` varchar(200) NOT NULL,
  `trato` varchar(250) NOT NULL DEFAULT '0',
  `traaccnum` int(150) NOT NULL DEFAULT '0',
  `cusnam` varchar(250) NOT NULL,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `temp_pigmyagentposting`
--

CREATE TABLE IF NOT EXISTS `temp_pigmyagentposting` (
  `agenum` int(100) NOT NULL,
  `tradat` date NOT NULL,
  `debit` double NOT NULL,
  `credit` double NOT NULL,
  `nar` varchar(100) NOT NULL,
  `traby` int(10) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `typofpig` varchar(250) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `idno` int(200) NOT NULL AUTO_INCREMENT,
  `cusnam` varchar(250) NOT NULL,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `temp_rdagentcommision`
--

CREATE TABLE IF NOT EXISTS `temp_rdagentcommision` (
  `agenum` int(100) NOT NULL,
  `tradat` date NOT NULL,
  `nar` varchar(100) NOT NULL,
  `traby` int(5) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `frodat` date NOT NULL,
  `todat` date NOT NULL,
  `colamo` double NOT NULL,
  `comamo` double NOT NULL,
  `colper` double NOT NULL,
  `typofrd` varchar(250) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `idno` int(200) NOT NULL AUTO_INCREMENT,
  `chenum` varchar(150) NOT NULL,
  `trato` varchar(200) NOT NULL DEFAULT '0',
  `traaccnum` int(100) NOT NULL DEFAULT '0',
  `cusnam` varchar(250) NOT NULL,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `temp_rddeposit`
--

CREATE TABLE IF NOT EXISTS `temp_rddeposit` (
  `typofrd` varchar(250) NOT NULL,
  `accnum` int(100) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `tradat` date NOT NULL,
  `idnum` int(200) NOT NULL AUTO_INCREMENT,
  `credit` double NOT NULL,
  `enddat` date NOT NULL,
  `nar` varchar(100) NOT NULL,
  `vounum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `agenum` int(100) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `traby` int(5) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `record` int(11) NOT NULL DEFAULT '0',
  `cusnam` varchar(250) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `temp_sbtra`
--

CREATE TABLE IF NOT EXISTS `temp_sbtra` (
  `typofsb` varchar(250) NOT NULL,
  `accnum` int(100) NOT NULL,
  `debit` double NOT NULL,
  `credit` double NOT NULL,
  `traby` int(5) NOT NULL,
  `nar` varchar(100) NOT NULL,
  `dat` date NOT NULL,
  `idnum` int(11) NOT NULL AUTO_INCREMENT,
  `vounum` varchar(100) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `traaccnum` int(11) NOT NULL DEFAULT '0',
  `traheanam` varchar(250) NOT NULL DEFAULT '0',
  `close` int(11) NOT NULL DEFAULT '0',
  `cusnam` varchar(250) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `temp_sharetran`
--

CREATE TABLE IF NOT EXISTS `temp_sharetran` (
  `dat` date NOT NULL,
  `shanam` varchar(250) NOT NULL,
  `shanum` int(100) NOT NULL,
  `debcre` int(10) NOT NULL,
  `traby` int(10) NOT NULL,
  `chenum` varchar(100) NOT NULL,
  `trato` varchar(100) NOT NULL DEFAULT '0',
  `traaccnum` int(50) NOT NULL DEFAULT '0',
  `facval` double NOT NULL,
  `numofsha` int(100) NOT NULL,
  `entfee` double NOT NULL,
  `sercha` double NOT NULL,
  `mis` double NOT NULL,
  `nar` varchar(100) NOT NULL,
  `idnum` int(11) NOT NULL AUTO_INCREMENT,
  `vounum` varchar(100) NOT NULL,
  `creusenam` varchar(250) NOT NULL,
  `shafro` int(100) NOT NULL,
  `shato` int(100) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `close` int(11) NOT NULL DEFAULT '0',
  `cusnam` varchar(250) NOT NULL,
  PRIMARY KEY (`idnum`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `termdepositeoffer`
--

CREATE TABLE IF NOT EXISTS `termdepositeoffer` (
  `selterdepeng` varchar(250) NOT NULL,
  `offnameng` varchar(250) NOT NULL,
  `offnamkan` varchar(250) NOT NULL,
  `extint` double NOT NULL,
  `bracod` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `terminterest`
--

CREATE TABLE IF NOT EXISTS `terminterest` (
  `terdepnameng` varchar(250) NOT NULL,
  `namofsla` int(100) NOT NULL,
  `interest` double NOT NULL,
  `dat` date NOT NULL,
  `idno` int(200) NOT NULL AUTO_INCREMENT,
  `bracod` varchar(100) NOT NULL,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=12 ;

-- --------------------------------------------------------

--
-- Table structure for table `userlogin`
--

CREATE TABLE IF NOT EXISTS `userlogin` (
  `joidat` date NOT NULL,
  `namofuse` varchar(250) NOT NULL,
  `lognam` varchar(250) NOT NULL,
  `pas` varchar(100) NOT NULL,
  `pashin` varchar(100) NOT NULL,
  `allvouedi` int(5) NOT NULL,
  `alledi` int(5) NOT NULL,
  `alldatloc` int(5) NOT NULL,
  `allbacdatent` int(5) NOT NULL,
  `allvoutra` int(5) NOT NULL,
  `allmasset` int(5) NOT NULL,
  `allacccre` int(5) NOT NULL,
  `useadd` varchar(250) NOT NULL,
  `mobnum` varchar(50) NOT NULL,
  `allusecre` int(5) NOT NULL,
  `bracod` varchar(100) NOT NULL,
  `allpasoffper` int(5) NOT NULL,
  `status` int(11) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  `allcasent` int(5) NOT NULL,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=15 ;

-- --------------------------------------------------------

--
-- Table structure for table `usertime`
--

CREATE TABLE IF NOT EXISTS `usertime` (
  `usenam` varchar(250) NOT NULL,
  `dat` date NOT NULL,
  `logtyp` int(5) NOT NULL,
  `logtime` time NOT NULL,
  `bracod` varchar(200) NOT NULL,
  `idno` int(250) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=22538 ;

-- --------------------------------------------------------

--
-- Table structure for table `version`
--

CREATE TABLE IF NOT EXISTS `version` (
  `name` double(50,2) NOT NULL,
  `idno` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

-- --------------------------------------------------------

--
-- Table structure for table `voucherprinting`
--

CREATE TABLE IF NOT EXISTS `voucherprinting` (
  `totjam` double NOT NULL,
  `totkar` double NOT NULL,
  `inte` double NOT NULL,
  `panint` double NOT NULL,
  `misc` double NOT NULL,
  `cash` int(10) NOT NULL,
  `contra` int(10) NOT NULL,
  `accnam` varchar(250) NOT NULL,
  `vouno` varchar(100) NOT NULL,
  `accnum` varchar(100) NOT NULL,
  `cernum` varchar(100) NOT NULL,
  `heanam` varchar(250) NOT NULL,
  `dat` date NOT NULL,
  `bracod` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
