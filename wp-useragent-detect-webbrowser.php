<?php
/* Copyright 2008-2016  Kyle Baker  (email: kyleabaker@gmail.com)

This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation; either version 3 of the License, or
any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with this program; if not, write to the Free Software
Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA
*/

// Security measure
defined( 'ABSPATH' ) or die( 'Cannot access pages directly.' );

// Detect Web Browsers
function wpua_detect_webbrowser()
{
	global $useragent;

	if (preg_match('/360se/i', $useragent))
	{
		$link = 'http://se.360.cn/';
		$title = '360Safe Explorer';
		$code = '360se';
	}
	elseif (preg_match('/Abolimba/i', $useragent))
	{
		$link = 'http://www.aborange.de/products/freeware/abolimba-multibrowser.php';
		$title = 'Abolimba';
		$code = 'abolimba';
	}
	elseif (preg_match('/Acoo\ Browser/i', $useragent))
	{
		$link = 'http://www.acoobrowser.com/';
		$title = 'Acoo '.wpua_detect_browser_version('Browser');
		$code = 'acoobrowser';
	}
	elseif (preg_match('/Alienforce/i', $useragent))
	{
		$link = 'http://sourceforge.net/projects/alienforce/';
		$title = wpua_detect_browser_version('Alienforce');
		$code = 'alienforce';
	}
	elseif (preg_match('/Amaya/i', $useragent))
	{
		$link = 'http://www.w3.org/Amaya/';
		$title = wpua_detect_browser_version('Amaya');
		$code = 'amaya';
	}
	elseif (preg_match('/Amiga-AWeb/i', $useragent))
	{
		$link = 'http://aweb.sunsite.dk/';
		$title = 'Amiga '.wpua_detect_browser_version('AWeb');
		$code = 'amiga-aweb';
	}
	elseif (preg_match('/MRCHROME/i', $useragent))
	{
		$link = 'http://amigo.mail.ru/';
		$title = 'Amigo';
		$code = 'amigo';
	}
	elseif (preg_match('/America\ Online\ Browser/i', $useragent))
	{
		$link = 'http://downloads.channel.aol.com/browser';
		$title = 'America Online '.wpua_detect_browser_version('Browser');
		$code = 'aol';
	}
	elseif (preg_match('/AmigaVoyager/i', $useragent))
	{
		$link = 'http://v3.vapor.com/voyager/';
		$title = 'Amiga '.wpua_detect_browser_version('Voyager');
		$code = 'amigavoyager';
	}
	elseif (preg_match('/ANTFresco/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/Fresco_(web_browser)';
		$title = 'ANT '.wpua_detect_browser_version('Fresco');
		$code = 'antfresco';
	}
	elseif (preg_match('/AOL/i', $useragent))
	{
		$link = 'http://downloads.channel.aol.com/browser';
		$title = wpua_detect_browser_version('AOL');
		$code = 'aol';
	}
	elseif (preg_match('/Arora/i', $useragent))
	{
		$link = 'http://code.google.com/p/arora/';
		$title = wpua_detect_browser_version('Arora');
		$code = 'arora';
	}
	elseif (preg_match('/AtomicBrowser/i', $useragent))
	{
		$link = 'http://www.atomicwebbrowser.com/';
		$title = wpua_detect_browser_version('AtomicBrowser');
		$code = 'atomicwebbrowser';
	}
	elseif (preg_match('/Avant\ Browser/i', $useragent))
	{
		$link = 'http://www.avantbrowser.com/';
		$title = 'Avant '.wpua_detect_browser_version('Browser');
		$code = 'avantbrowser';
	}
	elseif (preg_match('/WhiteHat\ Aviator/i', $useragent))
	{
		$link = 'http://www.whitehatsec.com/aviator/';
		$title = wpua_detect_browser_version('Aviator');
		$code = 'aviator';
	}
	elseif (preg_match('/baidubrowser/i', $useragent))
	{
		$link = 'http://liulanqi.baidu.com/';
		$title = 'Baidu '.wpua_detect_browser_version('Browser');
		$code = 'baidubrowser';
	}
	elseif (preg_match('/\ Spark/i', $useragent))
	{
		$link = 'http://en.browser.baidu.com/';
		$title = 'Baidu '.wpua_detect_browser_version('Spark');
		$code = 'baiduspark';
	}
	elseif (preg_match('/BarcaPro/i', $useragent))
	{
		$link = 'http://www.pocosystems.com/home/index.php?option=content&task=category&sectionid=2&id=9&Itemid=27';
		$title = wpua_detect_browser_version('BarcaPro');
		$code = 'barca';
	}
	elseif (preg_match('/Barca/i', $useragent))
	{
		$link = 'http://www.pocosystems.com/home/index.php?option=content&task=category&sectionid=2&id=9&Itemid=27';
		$title = wpua_detect_browser_version('Barca');
		$code = 'barca';
	}
	elseif (preg_match('/Beamrise/i', $useragent))
	{
		$link = 'http://www.beamrise.com/';
		$title = wpua_detect_browser_version('Beamrise');
		$code = 'beamrise';
	}
	elseif (preg_match('/Beonex/i', $useragent))
	{
		$link = 'http://www.beonex.com/';
		$title = wpua_detect_browser_version('Beonex');
		$code = 'beonex';
	}
	elseif (preg_match('/BlackBerry/i', $useragent))
	{
		$link = 'http://www.blackberry.com/';
		$title = wpua_detect_browser_version('BlackBerry');
		$code = 'blackberry';
	}
	elseif (preg_match('/Blackbird/i', $useragent))
	{
		$link = 'http://www.blackbirdbrowser.com/';
		$title = wpua_detect_browser_version('Blackbird');
		$code = 'blackbird';
	}
	elseif (preg_match('/BlackHawk/i', $useragent))
	{
		$link = 'http://www.netgate.sk/blackhawk/help/welcome-to-blackhawk-web-browser.html';
		$title = wpua_detect_browser_version('BlackHawk');
		$code = 'blackhawk';
	}
	elseif (preg_match('/Blazer/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/Blazer_(web_browser)';
		$title = wpua_detect_browser_version('Blazer');
		$code = 'blazer';
	}
	elseif (preg_match('/Bolt/i', $useragent))
	{
		$link = 'http://www.boltbrowser.com/';
		$title = wpua_detect_browser_version('Bolt');
		$code = 'bolt';
	}
	elseif (preg_match('/BonEcho/i', $useragent))
	{
		$link = 'http://www.mozilla.org/projects/minefield/';
		$title = wpua_detect_browser_version('BonEcho');
		$code = 'firefoxdevpre';
	}
	elseif (preg_match('/BrowseX/i', $useragent))
	{
		$link = 'http://pdqi.com/browsex/';
		$title = 'BrowseX';
		$code = 'browsex';
	}
	elseif (preg_match('/Browzar/i', $useragent))
	{
		$link = 'http://www.browzar.com/';
		$title = wpua_detect_browser_version('Browzar');
		$code = 'browzar';
	}
	elseif (preg_match('/Bunjalloo/i', $useragent))
	{
		$link = 'http://code.google.com/p/quirkysoft/';
		$title = wpua_detect_browser_version('Bunjalloo');
		$code = 'bunjalloo';
	}
	elseif (preg_match('/Camino/i', $useragent))
	{
		$link = 'http://www.caminobrowser.org/';
		$title = wpua_detect_browser_version('Camino');
		$code = 'camino';
	}
	elseif (preg_match('/Cayman\ Browser/i', $useragent))
	{
		$link = 'http://www.caymanbrowser.com/';
		$title = 'Cayman '.wpua_detect_browser_version('Browser');
		$code = 'caymanbrowser';
	}
	elseif (preg_match('/Charon/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/Charon_(web_browser)';
		$title = wpua_detect_browser_version('Charon');
		$code = 'null';
	}
	elseif (preg_match('/Cheshire/i', $useragent))
	{
		$link = 'http://downloads.channel.aol.com/browser';
		$title = wpua_detect_browser_version('Cheshire');
		$code = 'aol';
	}
	elseif (preg_match('/Chimera/i', $useragent))
	{
		$link = 'http://www.chimera.org/';
		$title = wpua_detect_browser_version('Chimera');
		$code = 'null';
	}
	elseif (preg_match('/chromeframe/i', $useragent))
	{
		$link = 'http://code.google.com/chrome/chromeframe/';
		$title = wpua_detect_browser_version('chromeframe');
		$code = 'google';
	}
	elseif (preg_match('/ChromePlus/i', $useragent))
	{
		$link = 'http://www.chromeplus.org/';
		$title = wpua_detect_browser_version('ChromePlus');
		$code = 'chromeplus';
	}
	elseif (preg_match('/Iron/i', $useragent))
	{
		$link = 'http://www.srware.net/';
		$title = 'SRWare '.wpua_detect_browser_version('Iron');
		$code = 'srwareiron';
	}
	elseif (preg_match('/Chromium/i', $useragent))
	{
		$link = 'http://www.chromium.org/';
		$title = wpua_detect_browser_version('Chromium');
		$code = 'chromium';
	}
	elseif (preg_match('/Classilla/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/Classilla';
		$title = wpua_detect_browser_version('Classilla');
		$code = 'classilla';
	}
	elseif (preg_match('/Coast/i', $useragent))
	{
		$link = 'http://coastbyopera.com/';
		$title = wpua_detect_browser_version('Coast');
		$code = 'coast';
	}
	elseif (preg_match('/coc_coc_browser/i', $useragent))
	{
		$link = 'http://coccoc.vn/';
		$title = wpua_detect_browser_version('coc_coc_browser');
		$code = 'coccoc';
	}
	elseif (preg_match('/Columbus/i', $useragent))
	{
		$link = 'http://www.columbus-browser.com/';
		$title = wpua_detect_browser_version('Columbus');
		$code = 'columbus';
	}
	elseif (preg_match('/CometBird/i', $useragent))
	{
		$link = 'http://www.cometbird.com/';
		$title = wpua_detect_browser_version('CometBird');
		$code = 'cometbird';
	}
	elseif (preg_match('/Comodo_Dragon/i', $useragent))
	{
		$link = 'http://www.comodo.com/home/internet-security/browser.php';
		$title = 'Comodo '.wpua_detect_browser_version('Dragon');
		$code = 'comodo-dragon';
	}
	elseif (preg_match('/Conkeror/i', $useragent))
	{
		$link = 'http://www.conkeror.org/';
		$title = wpua_detect_browser_version('Conkeror');
		$code = 'conkeror';
	}
	elseif (preg_match('/CoolNovo/i', $useragent))
	{
		$link = 'http://www.coolnovo.com/';
		$title = wpua_detect_browser_version('CoolNovo');
		$code = 'coolnovo';
	}
	elseif (preg_match('/CoRom/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/C%E1%BB%9D_R%C3%B4m%2B_(browser)';
		$title = wpua_detect_browser_version('CoRom');
		$code = 'corom';
	}
	elseif (preg_match('/Crazy\ Browser/i', $useragent))
	{
		$link = 'http://www.crazybrowser.com/';
		$title = 'Crazy '.wpua_detect_browser_version('Browser');
		$code = 'crazybrowser';
	}
	elseif (preg_match('/CrMo/i', $useragent))
	{
		$link = 'http://www.google.com/chrome';
		$title = wpua_detect_browser_version('CrMo');
		$code = 'chrome';
	}
	elseif (preg_match('/Cruz/i', $useragent))
	{
		$link = 'http://www.cruzapp.com/';
		$title = wpua_detect_browser_version('Cruz');
		$code = 'cruz';
	}
	elseif (preg_match('/Cyberdog/i', $useragent))
	{
		$link = 'http://www.cyberdog.org/about/cyberdog/cyberbrowse.html';
		$title = wpua_detect_browser_version('Cyberdog');
		$code = 'cyberdog';
	}
	elseif (preg_match('/DPlus/i', $useragent))
	{
		$link = 'http://dplus-browser.sourceforge.net/';
		$title = wpua_detect_browser_version('DPlus');
		$code = 'dillo';
	}
	elseif (preg_match('/Deepnet\ Explorer/i', $useragent))
	{
		$link = 'http://www.deepnetexplorer.com/';
		$title = wpua_detect_browser_version('Deepnet Explorer');
		$code = 'deepnetexplorer';
	}
	elseif (preg_match('/Demeter/i', $useragent))
	{
		$link = 'http://www.hurrikenux.com/Demeter/';
		$title = wpua_detect_browser_version('Demeter');
		$code = 'demeter';
	}
	elseif (preg_match('/DeskBrowse/i', $useragent))
	{
		$link = 'http://www.deskbrowse.org/';
		$title = wpua_detect_browser_version('DeskBrowse');
		$code = 'deskbrowse';
	}
	elseif (preg_match('/Dillo/i', $useragent))
	{
		$link = 'http://www.dillo.org/';
		$title = wpua_detect_browser_version('Dillo');
		$code = 'dillo';
	}
	elseif (preg_match('/DoCoMo/i', $useragent))
	{
		$link = 'http://www.nttdocomo.com/';
		$title = wpua_detect_browser_version('DoCoMo');
		$code = 'null';
	}
	elseif (preg_match('/DocZilla/i', $useragent))
	{
		$link = 'http://www.doczilla.com/';
		$title = wpua_detect_browser_version('DocZilla');
		$code = 'doczilla';
	}
	elseif (preg_match('/Dolfin/i', $useragent))
	{
		$link = 'http://www.samsungmobile.com/';
		$title = wpua_detect_browser_version('Dolfin');
		$code = 'samsung';
	}
	elseif (preg_match('/Dooble/i', $useragent))
	{
		$link = 'http://dooble.sourceforge.net/';
		$title = wpua_detect_browser_version('Dooble');
		$code = 'dooble';
	}
	elseif (preg_match('/Doris/i', $useragent))
	{
		$link = 'http://www.anygraaf.fi/browser/indexe.htm';
		$title = wpua_detect_browser_version('Doris');
		$code = 'doris';
	}
	elseif (preg_match('/Dorothy/i', $useragent))
	{
		$link = 'http://www.dorothybrowser.com/';
		$title = wpua_detect_browser_version('Dorothy');
		$code = 'dorothybrowser';
	}
	elseif (preg_match('/DPlus/i', $useragent))
	{
		$link = 'http://dplus-browser.sourceforge.net/';
		$title = wpua_detect_browser_version('DPlus');
		$code = 'dillo';
	}
	elseif (preg_match('/Edbrowse/i', $useragent))
	{
		$link = 'http://edbrowse.sourceforge.net/';
		$title = wpua_detect_browser_version('Edbrowse');
		$code = 'edbrowse';
	}
	elseif (preg_match('/Element\ Browser/i', $useragent))
	{
		$link = 'http://www.elementsoftware.co.uk/software/elementbrowser/';
		$title = 'Element '.wpua_detect_browser_version('Browser');
		$code = 'elementbrowser';
	}
	elseif (preg_match('/Elinks/i', $useragent))
	{
		$link = 'http://elinks.or.cz/';
		$title = wpua_detect_browser_version('Elinks');
		$code = 'elinks';
	}
	elseif (preg_match('/Enigma\ Browser/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/Enigma_Browser';
		$title = 'Enigma '.wpua_detect_browser_version('Browser');
		$code = 'enigmabrowser';
	}
	elseif (preg_match('/EnigmaFox/i', $useragent))
	{
		$link = '#';
		$title = wpua_detect_browser_version('EnigmaFox');
		$code = 'null';
	}
	elseif (preg_match('/Epic/i', $useragent))
	{
		$link = 'http://www.epicbrowser.com/';
		$title = wpua_detect_browser_version('Epic');
		$code = 'epicbrowser';
	}
	elseif (preg_match('/Epiphany/i', $useragent))
	{
		$link = 'http://gnome.org/projects/epiphany/';
		$title = wpua_detect_browser_version('Epiphany');
		$code = 'epiphany';
	}
	elseif (preg_match('/Escape/i', $useragent))
	{
		$link = 'http://www.espial.com/products/evo_browser/';
		$title = 'Espial TV Browser '.wpua_detect_browser_version('Escape');
		$code = 'espialtvbrowser';
	}
	elseif (preg_match('/Espial/i', $useragent))
	{
		$link = 'http://www.espial.com/products/evo_browser/';
		$title = 'Espial TV Browser '.wpua_detect_browser_version('Espial');
		$code = 'espialtvbrowser';
	}
	elseif (preg_match('/Fennec/i', $useragent))
	{
		$link = 'https://wiki.mozilla.org/Fennec';
		$title = wpua_detect_browser_version('Fennec');
		$code = 'fennec';
	}
	elseif (preg_match('/Firebird/i', $useragent))
	{
		$link = 'http://seb.mozdev.org/firebird/';
		$title = wpua_detect_browser_version('Firebird');
		$code = 'firebird';
	}
	elseif (preg_match('/Fireweb\ Navigator/i', $useragent))
	{
		$link = 'http://www.arsslensoft.tk/?q=node/7';
		$title = wpua_detect_browser_version('Fireweb Navigator');
		$code = 'firewebnavigator';
	}
	elseif (preg_match('/Flock/i', $useragent))
	{
		$link = 'http://www.flock.com/';
		$title = wpua_detect_browser_version('Flock');
		$code = 'flock';
	}
	elseif (preg_match('/Fluid/i', $useragent))
	{
		$link = 'http://www.fluidapp.com/';
		$title = wpua_detect_browser_version('Fluid');
		$code = 'fluid';
	}
	elseif (preg_match('/Galaxy/i', $useragent)
		&& !preg_match('/Chrome/i', $useragent))
	{
		$link = 'http://www.traos.org/';
		$title = wpua_detect_browser_version('Galaxy');
		$code = 'galaxy';
	}
	elseif (preg_match('/Galeon/i', $useragent))
	{
		$link = 'http://galeon.sourceforge.net/';
		$title = wpua_detect_browser_version('Galeon');
		$code = 'galeon';
	}
	elseif (preg_match('/GlobalMojo/i', $useragent))
	{
		$link = 'http://www.globalmojo.com/';
		$title = wpua_detect_browser_version('GlobalMojo');
		$code = 'globalmojo';
	}
	elseif (preg_match('/GoBrowser/i', $useragent))
	{
		$link = 'http://www.gobrowser.cn/';
		$title = 'GO '.wpua_detect_browser_version('Browser');
		$code = 'gobrowser';
	}
	elseif (preg_match('/Google\ Wireless\ Transcoder/i', $useragent))
	{
		$link = 'http://google.com/gwt/n';
		$title = 'Google Wireless Transcoder';
		$code = 'google';
	}
	elseif (preg_match('/GoSurf/i', $useragent))
	{
		$link = 'http://gosurfbrowser.com/?ln=en';
		$title = wpua_detect_browser_version('GoSurf');
		$code = 'gosurf';
	}
	elseif (preg_match('/GranParadiso/i', $useragent))
	{
		$link = 'http://www.mozilla.org/';
		$title = wpua_detect_browser_version('GranParadiso');
		$code = 'firefoxdevpre';
	}
	elseif (preg_match('/GreenBrowser/i', $useragent))
	{
		$link = 'http://www.morequick.com/';
		$title = wpua_detect_browser_version('GreenBrowser');
		$code = 'greenbrowser';
	}
	elseif (preg_match('/GSA/i', $useragent)
		&& preg_match('/Mobile/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/Google_Search#Mobile_app';
		$title = wpua_detect_browser_version('GSA');
		$code = 'google';
	}
	elseif (preg_match('/Hana/i', $useragent))
	{
		$link = 'http://www.alloutsoftware.com/';
		$title = wpua_detect_browser_version('Hana');
		$code = 'hana';
	}
	elseif (preg_match('/HotJava/i', $useragent))
	{
		$link = 'http://java.sun.com/products/archive/hotjava/';
		$title = wpua_detect_browser_version('HotJava');
		$code = 'hotjava';
	}
	elseif (preg_match('/Hv3/i', $useragent))
	{
		$link = 'http://tkhtml.tcl.tk/hv3.html';
		$title = wpua_detect_browser_version('Hv3');
		$code = 'hv3';
	}
	elseif (preg_match('/Hydra\ Browser/i', $useragent))
	{
		$link = 'http://www.hydrabrowser.com/';
		$title = 'Hydra Browser';
		$code = 'hydrabrowser';
	}
	elseif (preg_match('/Iris/i', $useragent))
	{
		$link = 'http://www.torchmobile.com/';
		$title = wpua_detect_browser_version('Iris');
		$code = 'iris';
	}
	elseif (preg_match('/IBM\ WebExplorer/i', $useragent))
	{
		$link = 'http://www.networking.ibm.com/WebExplorer/';
		$title = 'IBM '.wpua_detect_browser_version('WebExplorer');
		$code = 'ibmwebexplorer';
	}
	elseif (preg_match('/IBrowse/i', $useragent))
	{
		$link = 'http://www.ibrowse-dev.net/';
		$title = wpua_detect_browser_version('IBrowse');
		$code = 'ibrowse';
	}
	elseif (preg_match('/iCab/i', $useragent))
	{
		$link = 'http://www.icab.de/';
		$title = wpua_detect_browser_version('iCab');
		$code = 'icab';
	}
	elseif (preg_match('/Ice Browser/i', $useragent))
	{
		$link = 'http://www.icesoft.com/products/icebrowser.html';
		$title = wpua_detect_browser_version('Ice Browser');
		$code = 'icebrowser';
	}
	elseif (preg_match('/Iceape/i', $useragent))
	{
		$link = 'http://packages.debian.org/iceape';
		$title = wpua_detect_browser_version('Iceape');
		$code = 'iceape';
	}
	elseif (preg_match('/IceCat/i', $useragent))
	{
		$link = 'http://gnuzilla.gnu.org/';
		$title = 'GNU '.wpua_detect_browser_version('IceCat');
		$code = 'icecat';
	}
	elseif (preg_match('/IceDragon/i', $useragent))
	{
		$link = 'http://www.comodo.com/home/browsers-toolbars/icedragon-browser.php';
		$title = wpua_detect_browser_version('IceDragon');
		$code = 'icedragon';
	}
	elseif (preg_match('/IceWeasel/i', $useragent))
	{
		$link = 'http://www.geticeweasel.org/';
		$title = wpua_detect_browser_version('IceWeasel');
		$code = 'iceweasel';
	}
	elseif (preg_match('/IEMobile/i', $useragent))
	{
		$link = 'http://www.microsoft.com/windowsmobile/en-us/downloads/microsoft/internet-explorer-mobile.mspx';
		$title = wpua_detect_browser_version('IEMobile');
		$code = 'msie-mobile';
	}
	elseif (preg_match('/iNet\ Browser/i', $useragent))
	{
		$link = 'http://alexanderjbeston.wordpress.com/';
		$title = 'iNet '.wpua_detect_browser_version('Browser');
		$code = 'null';
	}
	elseif (preg_match('/iRider/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/IRider';
		$title = wpua_detect_browser_version('iRider');
		$code = 'irider';
	}
	elseif (preg_match('/Iron/i', $useragent))
	{
		$link = 'http://www.srware.net/en/software_srware_iron.php';
		$title = wpua_detect_browser_version('Iron');
		$code = 'iron';
	}
	elseif (preg_match('/InternetSurfboard/i', $useragent))
	{
		$link = 'http://inetsurfboard.sourceforge.net/';
		$title = wpua_detect_browser_version('InternetSurfboard');
		$code = 'internetsurfboard';
	}
	elseif (preg_match('/Jasmine/i', $useragent))
	{
		$link = 'http://www.samsungmobile.com/';
		$title = wpua_detect_browser_version('Jasmine');
		$code = 'samsung';
	}
	elseif (preg_match('/K-Meleon/i', $useragent))
	{
		$link = 'http://kmeleon.sourceforge.net/';
		$title = wpua_detect_browser_version('K-Meleon');
		$code = 'kmeleon';
	}
	elseif (preg_match('/K-Ninja/i', $useragent))
	{
		$link = 'http://k-ninja-samurai.en.softonic.com/';
		$title = wpua_detect_browser_version('K-Ninja');
		$code = 'kninja';
	}
	elseif (preg_match('/Kapiko/i', $useragent))
	{
		$link = 'http://ufoxlab.googlepages.com/cooperation';
		$title = wpua_detect_browser_version('Kapiko');
		$code = 'kapiko';
	}
	elseif (preg_match('/Kazehakase/i', $useragent))
	{
		$link = 'http://kazehakase.sourceforge.jp/';
		$title = wpua_detect_browser_version('Kazehakase');
		$code = 'kazehakase';
	}
	elseif (preg_match('/Kinza/i', $useragent))
	{
		$link = 'http://www.kinza.jp/';
		$title = wpua_detect_browser_version('Kinza');
		$code = 'kinza';
	}
	elseif (preg_match('/Strata/i', $useragent))
	{
		$link = 'http://www.kirix.com/';
		$title = 'Kirix '.wpua_detect_browser_version('Strata');
		$code = 'kirix-strata';
	}
	elseif (preg_match('/KKman/i', $useragent))
	{
		$link = 'http://www.kkman.com.tw/';
		$title = wpua_detect_browser_version('KKman');
		$code = 'kkman';
	}
	elseif (preg_match('/KMail/i', $useragent))
	{
		$link = 'http://kontact.kde.org/kmail/';
		$title = wpua_detect_browser_version('KMail');
		$code = 'kmail';
	}
	elseif (preg_match('/KMLite/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/K-Meleon';
		$title = wpua_detect_browser_version('KMLite');
		$code = 'kmeleon';
	}
	elseif (preg_match('/Konqueror/i', $useragent))
	{
		$link = 'http://konqueror.kde.org/';
		$title = wpua_detect_browser_version('Konqueror');
		$code = 'konqueror';
	}
	elseif (preg_match('/Kylo/i', $useragent))
	{
		$link = 'http://kylo.tv/';
		$title = wpua_detect_browser_version('Kylo');
		$code = 'kylo';
	}
	elseif (preg_match('/LBrowser/i', $useragent))
	{
		$link = 'http://wiki.freespire.org/index.php/Web_Browser';
		$title = wpua_detect_browser_version('LBrowser');
		$code = 'lbrowser';
	}
	elseif (preg_match('/LG Browser/i', $useragent))
	{
		$link = 'http://developer.lgappstv.com/TV_HELP/index.jsp?topic=%2Flge.tvsdk.developing.book%2Fhtml%2FDeveloping+Web+App%2FDeveloping+Web+App%2FWeb+Engine.htm';
		$title = 'LG Web '.wpua_detect_browser_version('Browser');
		$code = 'lgbrowser';
	}
	elseif (preg_match('/LeechCraft/i', $useragent))
	{
		$link = 'http://leechcraft.org/';
		$title = 'LeechCraft';
		$code = 'null';
	}
	elseif (preg_match('/Links/i', $useragent)
		&& !preg_match('/online\ link\ validator/i', $useragent))
	{
		$link = 'http://links.sourceforge.net/';
		$title = wpua_detect_browser_version('Links');
		$code = 'links';
	}
	elseif (preg_match('/Lobo/i', $useragent))
	{
		$link = 'http://www.lobobrowser.org/';
		$title = wpua_detect_browser_version('Lobo');
		$code = 'lobo';
	}
	elseif (preg_match('/lolifox/i', $useragent))
	{
		$link = 'http://www.lolifox.com/';
		$title = wpua_detect_browser_version('lolifox');
		$code = 'lolifox';
	}
	elseif (preg_match('/Lorentz/i', $useragent))
	{
		$link = 'http://news.softpedia.com/news/Firefox-Codenamed-Lorentz-Drops-in-March-2010-130855.shtml';
		$title = wpua_detect_browser_version('Lorentz');
		$code = 'firefoxdevpre';
	}
	elseif (preg_match('/luakit/i', $useragent))
	{
		$link = 'http://luakit.org/';
		$title = 'luakit';
		$code = 'luakit';
	}
	elseif (preg_match('/Lunascape/i', $useragent))
	{
		$link = 'http://www.lunascape.tv';
		$title = wpua_detect_browser_version('Lunascape');
		$code = 'lunascape';
	}
	elseif (preg_match('/Lynx/i', $useragent))
	{
		$link = 'http://lynx.browser.org/';
		$title = wpua_detect_browser_version('Lynx');
		$code = 'lynx';
	}
	elseif (preg_match('/Madfox/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/Madfox';
		$title = wpua_detect_browser_version('Madfox');
		$code = 'madfox';
	}
	elseif (preg_match('/Maemo\ Browser/i', $useragent))
	{
		$link = 'http://maemo.nokia.com/features/maemo-browser/';
		$title = wpua_detect_browser_version('Maemo Browser');
		$code = 'maemo';
	}
	elseif (preg_match('/Maxthon/i', $useragent))
	{
		$link = 'http://www.maxthon.com/';
		$title = wpua_detect_browser_version('Maxthon');
		$code = 'maxthon';
	}
	elseif (preg_match('/\ MIB\//i', $useragent))
	{
		$link = 'http://www.motorola.com/content.jsp?globalObjectId=1827-4343';
		$title = wpua_detect_browser_version('MIB');
		$code = 'mib';
	}
	elseif (preg_match('/Tablet\ browser/i', $useragent))
	{
		$link = 'http://browser.garage.maemo.org/';
		$title = wpua_detect_browser_version('Tablet browser');
		$code = 'microb';
	}
	elseif (preg_match('/Midori/i', $useragent))
	{
		$link = 'http://www.twotoasts.de/index.php?/pages/midori_summary.html';
		$title = wpua_detect_browser_version('Midori');
		$code = 'midori';
	}
	elseif (preg_match('/Minefield/i', $useragent))
	{
		$link = 'http://www.mozilla.org/projects/minefield/';
		$title = wpua_detect_browser_version('Minefield');
		$code = 'minefield';
	}
	elseif (preg_match('/MiniBrowser/i', $useragent))
	{
		$link = 'http://dmkho.tripod.com/';
		$title = wpua_detect_browser_version('MiniBrowser');
		$code = 'minibrowser';
	}
	elseif (preg_match('/Minimo/i', $useragent))
	{
		$link = 'http://www-archive.mozilla.org/projects/minimo/';
		$title = wpua_detect_browser_version('Minimo');
		$code = 'minimo';
	}
	elseif (preg_match('/Mosaic/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/Mosaic_(web_browser)';
		$title = wpua_detect_browser_version('Mosaic');
		$code = 'mosaic';
	}
	elseif (preg_match('/MozillaDeveloperPreview/i', $useragent))
	{
		$link = 'http://www.mozilla.org/projects/devpreview/releasenotes/';
		$title = wpua_detect_browser_version('MozillaDeveloperPreview');
		$code = 'firefoxdevpre';
	}
	elseif (preg_match('/MQQBrowser/i', $useragent))
	{
		$link = 'http://browser.qq.com/';
		$title = 'QQbrowser';
		$code = 'qqbrowser';
	}
	elseif (preg_match('/Multi-Browser/i', $useragent))
	{
		$link = 'http://www.multibrowser.de/';
		$title = wpua_detect_browser_version('Multi-Browser');
		$code = 'multi-browserxp';
	}
	elseif (preg_match('/MultiZilla/i', $useragent))
	{
		$link = 'http://multizilla.mozdev.org/';
		$title = wpua_detect_browser_version('MultiZilla');
		$code = 'mozilla';
	}
	elseif (preg_match('/MxNitro/i', $useragent))
	{
		$link = 'http://usa.maxthon.com/mxnitro/';
		$title = wpua_detect_browser_version('MxNitro');
		$code = 'mxnitro';
	}
	elseif (preg_match('/myibrow/i', $useragent)
		&& preg_match('/My\ Internet\ Browser/i', $useragent))
	{
		$link = 'http://myinternetbrowser.webove-stranky.org/';
		$title = wpua_detect_browser_version('myibrow');
		$code = 'my-internet-browser';
	}
	elseif (preg_match('/MyIE2/i', $useragent))
	{
		$link = 'http://www.myie2.com/';
		$title = wpua_detect_browser_version('MyIE2');
		$code = 'myie2';
	}
	elseif (preg_match('/Namoroka/i', $useragent))
	{
		$link = 'https://wiki.mozilla.org/Firefox/Namoroka';
		$title = wpua_detect_browser_version('Namoroka');
		$code = 'firefoxdevpre';
	}
	elseif (preg_match('/Navigator/i', $useragent))
	{
		$link = 'http://netscape.aol.com/';
		$title = 'Netscape '.wpua_detect_browser_version('Navigator');
		$code = 'netscape';
	}
	elseif (preg_match('/NetBox/i', $useragent))
	{
		$link = 'http://www.netgem.com/';
		$title = wpua_detect_browser_version('NetBox');
		$code = 'netbox';
	}
	elseif (preg_match('/NetCaptor/i', $useragent))
	{
		$link = 'http://www.netcaptor.com/';
		$title = wpua_detect_browser_version('NetCaptor');
		$code = 'netcaptor';
	}
	elseif (preg_match('/NetFrontLifeBrowser/i', $useragent))
	{
		$link = 'http://gl.access-company.com/files/legacy/products/nflife/app_browser2.html';
		$title = wpua_detect_browser_version('NetFrontLifeBrowser');
		$code = 'netfrontlife';
	}
	elseif (preg_match('/NetFront/i', $useragent))
	{
		$link = 'http://www.access-company.com/';
		$title = wpua_detect_browser_version('NetFront');
		$code = 'netfront';
	}
	elseif (preg_match('/NetNewsWire/i', $useragent))
	{
		$link = 'http://www.newsgator.com/individuals/netnewswire/';
		$title = wpua_detect_browser_version('NetNewsWire');
		$code = 'netnewswire';
	}
	elseif (preg_match('/NetPositive/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/NetPositive';
		$title = wpua_detect_browser_version('NetPositive');
		$code = 'netpositive';
	}
	elseif (preg_match('/Netscape/i', $useragent))
	{
		$link = 'http://netscape.aol.com/';
		$title = wpua_detect_browser_version('Netscape');
		$code = 'netscape';
	}
	elseif (preg_match('/NetSurf/i', $useragent))
	{
		$link = 'http://www.netsurf-browser.org/';
		$title = wpua_detect_browser_version('NetSurf');
		$code = 'netsurf';
	}
	elseif (preg_match('/NF-Browser/i', $useragent))
	{
		$link = 'http://www.access-company.com/';
		$title = wpua_detect_browser_version('NF-Browser');
		$code = 'netfront';
	}
	elseif (preg_match('/Ninesky-android-mobile/i', $useragent))
	{
		$link = 'http://ninesky.com/';
		$title = wpua_detect_browser_version('Ninesky-android-mobile');
		$code = 'ninesky';
	}
	elseif (preg_match('/Nintendo 3DS/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/Internet_Browser_(Nintendo_3DS)';
		$title = 'Nintendo 3DS';
		$code = 'nintendo3dsbrowser';
	}
	elseif (preg_match('/NintendoBrowser/i', $useragent))
	{
		$link = 'http://www.netsurf-browser.org/';
		$title = 'Nintendo '.wpua_detect_browser_version('Browser');
		$code = 'nintendobrowser';
	}
	elseif (preg_match('/NokiaBrowser/i', $useragent))
	{
		$link = 'http://browser.nokia.com/';
		$title = 'Nokia '.wpua_detect_browser_version('Browser');
		$code = 'nokia';
	}
	elseif (preg_match('/Novarra-Vision/i', $useragent))
	{
		$link = 'http://www.novarra.com/';
		$title = 'Novarra '.wpua_detect_browser_version('Vision');
		$code = 'novarra';
	}
	elseif (preg_match('/Obigo/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/Obigo_Browser';
		$title = wpua_detect_browser_version('Obigo');
		$code = 'obigo';
	}
	elseif (preg_match('/OffByOne/i', $useragent))
	{
		$link = 'http://www.offbyone.com/';
		$title = 'Off By One';
		$code = 'offbyone';
	}
	elseif (preg_match('/OmniWeb/i', $useragent))
	{
		$link = 'http://www.omnigroup.com/applications/omniweb/';
		$title = wpua_detect_browser_version('OmniWeb');
		$code = 'omniweb';
	}
	elseif (preg_match('/OneBrowser/i', $useragent))
	{
		$link = 'http://one-browser.com/';
		$title = wpua_detect_browser_version('OneBrowser');
		$code = 'onebrowser';
	}
	elseif (preg_match('/Opera Mini/i', $useragent))
	{
		$link = 'http://www.opera.com/mini/';
		$title = wpua_detect_browser_version('Opera Mini');
		$code = 'opera-2';
	}
	elseif (preg_match('/Opera Mobi/i', $useragent))
	{
		$link = 'http://www.opera.com/mobile/';
		$title = wpua_detect_browser_version('Opera Mobi');
		$code = 'opera-2';
	}
	elseif (preg_match('/Opera Labs/i', $useragent)
		|| (preg_match('/Opera/i', $useragent)
			&& preg_match('/Edition Labs/i', $useragent)))
	{
		$link = 'http://labs.opera.com/';
		$title = wpua_detect_browser_version('Opera Labs');
		$code = 'opera-next';
	}
	elseif (preg_match('/Opera Next/i', $useragent)
		|| (preg_match('/Opera/i', $useragent)
			&& preg_match('/Edition Next/i', $useragent)))
	{
		$link = 'http://www.opera.com/support/kb/view/991/';
		$title = wpua_detect_browser_version('Opera Next');
		$code = 'opera-next';
	}
	elseif (preg_match('/Opera/i', $useragent))
	{
		$link = 'http://www.opera.com/';
		$title = wpua_detect_browser_version('Opera');
		$code = 'opera-1';
		if (preg_match('/Version/i', $useragent))
			$code = 'opera-2';
	}
	elseif (preg_match('/OPR/i', $useragent))
	{
		$link = 'http://www.opera.com/';
		if (preg_match('/(Edition Next)/i', $useragent))
		{
			$title = wpua_detect_browser_version('Opera Next');
			$code = 'opera-next';
		}
		elseif (preg_match('/(Edition Developer)/i', $useragent))
		{
			$title = wpua_detect_browser_version('Opera Developer');
			$code = 'opera-developer';
		}
		else
		{
			$title = wpua_detect_browser_version('Opera');
			$code = 'opera-1';
		}
	}
	elseif (preg_match('/Orca/i', $useragent))
	{
		$link = 'http://www.orcabrowser.com/';
		$title = wpua_detect_browser_version('Orca');
		$code = 'orca';
	}
	elseif (preg_match('/Oregano/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/Oregano_(web_browser)';
		$title = wpua_detect_browser_version('Oregano');
		$code = 'oregano';
	}
	elseif (preg_match('/Origyn\ Web\ Browser/i', $useragent))
	{
		$link = 'http://www.sand-labs.org/owb';
		$title = 'Oregano Web Browser';
		$code = 'owb';
	}
	elseif (preg_match('/osb-browser/i', $useragent))
	{
		$link = 'http://gtk-webcore.sourceforge.net/';
		$title = wpua_detect_browser_version('osb-browser');
		$code = 'null';
	}
	elseif (preg_match('/Otter/i', $useragent))
	{
		$link = 'http://otter-browser.org/';
		$title = wpua_detect_browser_version('Otter');
		$code = 'otter';
	}
	elseif (preg_match('/\ Pre\//i', $useragent))
	{
		$link = 'http://www.palm.com/us/products/phones/pre/index.html';
		$title = 'Palm '.wpua_detect_browser_version('Pre');
		$code = 'palmpre';
	}
	elseif (preg_match('/\ WebPro\//i', $useragent))
	{
		$link = 'http://www.hpwebos.com/us/support/handbooks/tungstent/webbrowser_hb.pdf';
		$title = 'Palm '.wpua_detect_browser_version('WebPro');
		$code = 'palmwebpro';
	}
	elseif (preg_match('/Palemoon/i', $useragent))
	{
		$link = 'http://www.palemoon.org/';
		$title = 'Pale '.wpua_detect_browser_version('Moon');
		$code = 'palemoon';
	}
	elseif (preg_match('/Patriott\:\:Browser/i', $useragent))
	{
		$link = 'http://madgroup.x10.mx/patriott1.php';
		$title = 'Patriott '.wpua_detect_browser_version('Browser');
		$code = 'patriott';
	}
	elseif (preg_match('/Perk/i', $useragent))
	{
		$link = 'http://www.perk.com/';
		$title = wpua_detect_browser_version('Perk');
		$code = 'perk';
	}
	elseif (preg_match('/Phaseout/i', $useragent))
	{
		$link = 'http://www.phaseout.net/';
		$title = 'Phaseout';
		$code = 'phaseout';
	}
	elseif (preg_match('/Phoenix/i', $useragent))
	{
		$link = 'http://www.mozilla.org/projects/phoenix/phoenix-release-notes.html';
		$title = wpua_detect_browser_version('Phoenix');
		$code = 'phoenix';
	}
	elseif (preg_match('/PlayStation\ 4/i', $useragent))
	{
		$link = 'http://us.playstation.com/';
		$title = 'PS4 Web Browser';
		$code = 'webkit';
	}
	elseif (preg_match('/Podkicker/i', $useragent))
	{
		$link = 'http://www.podkicker.com/';
		$title = wpua_detect_browser_version('Podkicker');
		$code = 'podkicker';
	}
	elseif (preg_match('/Podkicker\ Pro/i', $useragent))
	{
		$link = 'http://www.podkicker.com/';
		$title = wpua_detect_browser_version('Podkicker Pro');
		$code = 'podkicker';
	}
	elseif (preg_match('/Pogo/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/AT%26T_Pogo';
		$title = wpua_detect_browser_version('Pogo');
		$code = 'pogo';
	}
	elseif (preg_match('/Polaris/i', $useragent))
	{
		$link = 'http://www.infraware.co.kr/eng/01_product/product02.asp';
		$title = wpua_detect_browser_version('Polaris');
		$code = 'polaris';
	}
	elseif (preg_match('/Polarity/i', $useragent))
	{
		$link = 'http://polarityweb.webs.com/';
		$title = wpua_detect_browser_version('Polarity');
		$code = 'polarity';
	}
	elseif (preg_match('/Prism/i', $useragent))
	{
		$link = 'http://prism.mozillalabs.com/';
		$title = wpua_detect_browser_version('Prism');
		$code = 'prism';
	}
	elseif (preg_match('/Puffin/i', $useragent))
	{
		$link = 'http://www.puffinbrowser.com/';
		$title = wpua_detect_browser_version('Puffin');
		$code = 'puffin';
	}
	elseif (preg_match('/QtWeb\ Internet\ Browser/i', $useragent))
	{
		$link = 'http://www.qtweb.net/';
		$title = 'QtWeb Internet '.wpua_detect_browser_version('Browser');
		$code = 'qtwebinternetbrowser';
	}
	elseif (preg_match('/QupZilla/i', $useragent))
	{
		$link = 'http://www.qupzilla.com/';
		$title = wpua_detect_browser_version('QupZilla');
		$code = 'qupzilla';
	}
	elseif (preg_match('/Nichrome\/self/i', $useragent))
	{
		$link = 'http://soft.rambler.ru/browser/';
		$title = wpua_detect_browser_version('Nichrome\/self');
		$code = 'ramblerbrowser';
	}
	elseif (preg_match('/rekonq/i', $useragent))
	{
		$link = 'http://rekonq.sourceforge.net/';
		$title = 'rekonq';
		$code = 'rekonq';
	}
	elseif (preg_match('/retawq/i', $useragent))
	{
		$link = 'http://retawq.sourceforge.net/';
		$title = wpua_detect_browser_version('retawq');
		$code = 'terminal';
	}
	elseif (preg_match('/Roccat/i', $useragent))
	{
		$link = 'http://www.runecats.com/roccat.html';
		$title = wpua_detect_browser_version('Roccat');
		$code = 'roccatbrowser';
	}
	elseif (preg_match('/RockMelt/i', $useragent))
	{
		$link = 'http://www.rockmelt.com/';
		$title = wpua_detect_browser_version('RockMelt');
		$code = 'rockmelt';
	}
	elseif (preg_match('/Ryouko/i', $useragent))
	{
		$link = 'http://sourceforge.net/projects/ryouko/';
		$title = wpua_detect_browser_version('Ryouko');
		$code = 'ryouko';
	}
	elseif (preg_match('/SaaYaa/i', $useragent))
	{
		$link = 'http://www.saayaa.com/';
		$title = 'SaaYaa Explorer';
		$code = 'saayaa';
	}
	elseif (preg_match('/SeaMonkey/i', $useragent))
	{
		$link = 'http://www.seamonkey-project.org/';
		$title = wpua_detect_browser_version('SeaMonkey');
		$code = 'seamonkey';
	}
	elseif (preg_match('/SEMC-Browser/i', $useragent))
	{
		$link = 'http://www.sonyericsson.com/';
		$title = wpua_detect_browser_version('SEMC-Browser');
		$code = 'semcbrowser';
	}
	elseif (preg_match('/SEMC-java/i', $useragent))
	{
		$link = 'http://www.sonyericsson.com/';
		$title = wpua_detect_browser_version('SEMC-java');
		$code = 'semcbrowser';
	}
	elseif (preg_match('/Series60/i', $useragent)
		&& !preg_match('/Symbian/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/Web_Browser_for_S60';
		$title = 'Nokia '.wpua_detect_browser_version('Series60');
		$code = 's60';
	}
	elseif (preg_match('/S60/i', $useragent)
		&& !preg_match('/Symbian/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/Web_Browser_for_S60';
		$title = 'Nokia '.wpua_detect_browser_version('S60');
		$code = 's60';
	}
	elseif (preg_match('/SE\ /i', $useragent)
		&& preg_match('/MetaSr/i', $useragent))
	{
		$link = 'http://ie.sogou.com/';
		$title = 'Sogou Explorer';
		$code = 'sogou';
	}
	elseif (preg_match('/Seznam\.cz/i', $useragent))
	{
		$link = 'http://www.seznam.cz/prohlizec';
		$title = 'Seznam.'.wpua_detect_browser_version('cz');
		$code = 'seznam-cz';
	}
	elseif (preg_match('/Shiira/i', $useragent))
	{
		$link = 'http://www.shiira.jp/en.php';
		$title = wpua_detect_browser_version('Shiira');
		$code = 'shiira';
	}
	elseif (preg_match('/Shiretoko/i', $useragent))
	{
		$link = 'http://www.mozilla.org/';
		$title = wpua_detect_browser_version('Shiretoko');
		$code = 'firefoxdevpre';
	}
	elseif (preg_match('/Silk/i', $useragent)
		&& !preg_match('/PlayStation/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/Amazon_Silk';
		$title = 'Amazon '.wpua_detect_browser_version('Silk');
		$code = 'silk';
	}
	elseif (preg_match('/SiteKiosk/i', $useragent))
	{
		$link = 'http://www.sitekiosk.com/SiteKiosk/Default.aspx';
		$title = wpua_detect_browser_version('SiteKiosk');
		$code = 'sitekiosk';
	}
	elseif (preg_match('/SkipStone/i', $useragent))
	{
		$link = 'http://www.muhri.net/skipstone/';
		$title = wpua_detect_browser_version('SkipStone');
		$code = 'skipstone';
	}
	elseif (preg_match('/Skyfire/i', $useragent))
	{
		$link = 'http://www.skyfire.com/';
		$title = wpua_detect_browser_version('Skyfire');
		$code = 'skyfire';
	}
	elseif (preg_match('/Sleipnir/i', $useragent))
	{
		$link = 'http://www.fenrir-inc.com/other/sleipnir/';
		$title = wpua_detect_browser_version('Sleipnir');
		$code = 'sleipnir';
	}
	elseif (preg_match('/SlimBoat/i', $useragent))
	{
		$link = 'http://slimboat.com/';
		$title = wpua_detect_browser_version('SlimBoat');
		$code = 'slimboat';
	}
	elseif (preg_match('/SlimBrowser/i', $useragent))
	{
		$link = 'http://www.flashpeak.com/sbrowser/';
		$title = wpua_detect_browser_version('SlimBrowser');
		$code = 'slimbrowser';
	}
	elseif (preg_match('/SmartTV/i', $useragent))
	{
		$link = 'http://www.freethetvchallenge.com/details/faq';
		$title = wpua_detect_browser_version('SmartTV');
		$code = 'maplebrowser';
	}
	elseif (preg_match('/Songbird/i', $useragent))
	{
		$link = 'http://www.getsongbird.com/';
		$title = wpua_detect_browser_version('Songbird');
		$code = 'songbird';
	}
	elseif (preg_match('/Stainless/i', $useragent))
	{
		$link = 'http://www.stainlessapp.com/';
		$title = wpua_detect_browser_version('Stainless');
		$code = 'stainless';
	}
	elseif (preg_match('/SubStream/i', $useragent))
	{
		$link = 'http://itunes.apple.com/us/app/substream/id389906706?mt=8';
		$title = wpua_detect_browser_version('SubStream');
		$code = 'substream';
	}
	elseif (preg_match('/Sulfur/i', $useragent))
	{
		$link = 'http://www.flock.com/';
		$title = 'Flock '.wpua_detect_browser_version('Sulfur');
		$code = 'flock';
	}
	elseif (preg_match('/Sundance/i', $useragent))
	{
		$link = 'http://digola.com/sundance.html';
		$title = wpua_detect_browser_version('Sundance');
		$code = 'sundance';
	}
	elseif (preg_match('/Sundial/i', $useragent))
	{
		$link = 'http://www.sundialbrowser.com/';
		$title = wpua_detect_browser_version('Sundial');
		$code = 'sundial';
	}
	elseif (preg_match('/Sunrise/i', $useragent))
	{
		$link = 'http://www.sunrisebrowser.com/';
		$title = wpua_detect_browser_version('Sunrise');
		$code = 'sunrise';
	}
	elseif (preg_match('/Superbird/i', $useragent))
	{
		$link = 'http://superbird.me/';
		$title = wpua_detect_browser_version('Superbird');
		$code = 'superbird';
	}
	elseif (preg_match('/Surf/i', $useragent))
	{
		$link = 'http://surf.suckless.org/';
		$title = wpua_detect_browser_version('Surf');
		$code = 'surf';
	}
	elseif (preg_match('/Swiftfox/i', $useragent))
	{
		$link = 'http://www.getswiftfox.com/';
		$title = wpua_detect_browser_version('Swiftfox');
		$code = 'swiftfox';
	}
	elseif (preg_match('/Swiftweasel/i', $useragent))
	{
		$link = 'http://swiftweasel.tuxfamily.org/';
		$title = wpua_detect_browser_version('Swiftweasel');
		$code = 'swiftweasel';
	}
	elseif (preg_match('/Sylera/i', $useragent))
	{
		$link = 'http://dombla.net/sylera/';
		$title = wpua_detect_browser_version('Sylera');
		$code = 'null';
	}
	elseif (preg_match('/tear/i', $useragent))
	{
		$link = 'http://wiki.maemo.org/Tear';
		$title = 'Tear';
		$code = 'tear';
	}
	elseif (preg_match('/TeaShark/i', $useragent))
	{
		$link = 'http://www.teashark.com/';
		$title = wpua_detect_browser_version('TeaShark');
		$code = 'teashark';
	}
	elseif (preg_match('/Teleca/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/Obigo_Browser/';
		$title = wpua_detect_browser_version(' Teleca');
		$code = 'obigo';
	}
	elseif (preg_match('/TencentTraveler/i', $useragent))
	{
		$link = 'http://www.tencent.com/en-us/index.shtml';
		$title = 'Tencent '.wpua_detect_browser_version('Traveler');
		$code = 'tencenttraveler';
	}
	elseif (preg_match('/TenFourFox/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/TenFourFox';
		$title = wpua_detect_browser_version('TenFourFox');
		$code = 'tenfourfox';
	}
	elseif (preg_match('/QtCarBrowser/i', $useragent))
	{
		$link = 'http://www.teslamotors.com/';
		$title = 'Tesla Car Browser';
		$code = 'teslacarbrowser';
	}
	elseif (preg_match('/TheWorld/i', $useragent))
	{
		$link = 'http://www.ioage.com/';
		$title = 'TheWorld Browser';
		$code = 'theworld';
	}
	elseif (preg_match('/Thunderbird/i', $useragent))
	{
		$link = 'http://www.mozilla.com/thunderbird/';
		$title = wpua_detect_browser_version('Thunderbird');
		$code = 'thunderbird';
	}
	elseif (preg_match('/Tizen/i', $useragent))
	{
		$link = 'https://www.tizen.org/';
		$title = wpua_detect_browser_version('Tizen');
		$code = 'tizen';
	}
	elseif (preg_match('/Tjusig/i', $useragent))
	{
		$link = 'http://www.tjusig.cz/';
		$title = wpua_detect_browser_version('Tjusig');
		$code = 'tjusig';
	}
	elseif (preg_match('/TencentTraveler/i', $useragent))
	{
		$link = 'http://tt.qq.com/';
		$title = wpua_detect_browser_version('TencentTraveler');
		$code = 'tt-explorer';
	}
	elseif (preg_match('/uBrowser/i', $useragent))
	{
		$link = 'http://www.ubrowser.com/';
		$title = wpua_detect_browser_version('uBrowser');
		$code = 'ubrowser';
	}
	elseif ( (preg_match('/Ubuntu\;\ Mobile/i', $useragent) || preg_match('/Ubuntu\;\ Tablet/i', $useragent) &&
		preg_match('/WebKit/i', $useragent)) )
	{
		$link = 'https://launchpad.net/webbrowser-app';
		$title = 'Ubuntu Web Browser';
		$code = 'ubuntuwebbrowser';
	}
	elseif (preg_match('/UC\ Browser/i', $useragent))
	{
		$link = 'http://www.uc.cn/English/index.shtml';
		$title = wpua_detect_browser_version('UC Browser');
		$code = 'ucbrowser';
	}
	elseif (preg_match('/UCWEB/i', $useragent))
	{
		$link = 'http://www.ucweb.com/English/product.shtml';
		$title = wpua_detect_browser_version('UCWEB');
		$code = 'ucweb';
	}
	elseif (preg_match('/UltraBrowser/i', $useragent))
	{
		$link = 'http://www.ultrabrowser.com/';
		$title = wpua_detect_browser_version('UltraBrowser');
		$code = 'ultrabrowser';
	}
	elseif (preg_match('/UP.Browser/i', $useragent))
	{
		$link = 'http://www.openwave.com/';
		$title = wpua_detect_browser_version('UP.Browser');
		$code = 'openwave';
	}
	elseif (preg_match('/UP.Link/i', $useragent))
	{
		$link = 'http://www.openwave.com/';
		$title = wpua_detect_browser_version('UP.Link');
		$code = 'openwave';
	}
	elseif (preg_match('/Usejump/i', $useragent))
	{
		$link = 'http://www.usejump.com/';
		$title = wpua_detect_browser_version('Usejump');
		$code = 'usejump';
	}
	elseif (preg_match('/uZardWeb/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/UZard_Web';
		$title = wpua_detect_browser_version('uZardWeb');
		$code = 'uzardweb';
	}
	elseif (preg_match('/uZard/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/UZard_Web';
		$title = wpua_detect_browser_version('uZard');
		$code = 'uzardweb';
	}
	elseif (preg_match('/uzbl/i', $useragent))
	{
		$link = 'http://www.uzbl.org/';
		$title = 'uzbl';
		$code = 'uzbl';
	}
	elseif (preg_match('/Vivaldi/i', $useragent))
	{
		$link = 'http://vivaldi.com/';
		$title = wpua_detect_browser_version('Vivaldi');
		$code = 'vivaldi';
	}
	elseif (preg_match('/Vimprobable/i', $useragent))
	{
		$link = 'http://www.vimprobable.org/';
		$title = wpua_detect_browser_version('Vimprobable');
		$code = 'null';
	}
	elseif (preg_match('/Vonkeror/i', $useragent))
	{
		$link = 'http://zzo38computer.cjb.net/vonkeror/';
		$title = wpua_detect_browser_version('Vonkeror');
		$code = 'null';
	}
	elseif (preg_match('/w3m/i', $useragent))
	{
		$link = 'http://w3m.sourceforge.net/';
		$title = wpua_detect_browser_version('W3M');
		$code = 'w3m';
	}
	elseif (preg_match('/AppleWebkit/i', $useragent)
		&& preg_match('/WebPositive/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/WebPositive';
		$title = wpua_detect_browser_version('WebPositive');
		$code = 'webpositive';
	}
	elseif (preg_match('/AppleWebkit/i', $useragent)
		&& preg_match('/Android/i', $useragent)
		&& !preg_match('/Chrome/i', $useragent))
	{
		$link = 'http://developer.android.com/reference/android/webkit/package-summary.html';
		$title = wpua_detect_browser_version('Android Webkit');
		$code = 'android-webkit';
	}
	elseif (preg_match('/Waterfox/i', $useragent))
	{
		$link = 'http://www.waterfoxproject.org/';
		$title = wpua_detect_browser_version('Waterfox');
		$code = 'waterfox';
	}
	elseif (preg_match('/WebExplorer/i', $useragent))
	{
		$link = 'http://webexplorerbrasil.com/';
		$title = 'Web '.wpua_detect_browser_version('Explorer');
		$code = 'webexplorer';
	}
	elseif (preg_match('/WebianShell/i', $useragent))
	{
		$link = 'http://webian.org/shell/';
		$title = 'Webian '.wpua_detect_browser_version('Shell');
		$code = 'webianshell';
	}
	elseif (preg_match('/Webrender/i', $useragent))
	{
		$link = 'http://webrender.99k.org/';
		$title = 'Webrender';
		$code = 'webrender';
	}
	elseif (preg_match('/WeltweitimnetzBrowser/i', $useragent))
	{
		$link = 'http://weltweitimnetz.de/software/Browser.en.page';
		$title = 'Weltweitimnetz '.wpua_detect_browser_version('Browser');
		$code = 'weltweitimnetzbrowser';
	}
	elseif (preg_match('/wKiosk/i', $useragent))
	{
		$link = 'http://www.app4mac.com/store/index.php?target=products&product_id=9';
		$title = 'wKiosk';
		$code = 'wkiosk';
	}
	elseif (preg_match('/WorldWideWeb/i', $useragent))
	{
		$link = 'http://www.w3.org/People/Berners-Lee/WorldWideWeb.html';
		$title = wpua_detect_browser_version('WorldWideWeb');
		$code = 'worldwideweb';
	}
	elseif (preg_match('/wOSBrowser/i', $useragent)
		|| preg_match('/webOSBrowser/i', $useragent))
	{
		$link = 'http://www.hp.com/';
		$title = 'w'.wpua_detect_browser_version('OSBrowser');
		$code = 'webos';
	}
	elseif (preg_match('/wp-android/i', $useragent))
	{
		$link = 'http://android.wordpress.org/';
		$title = wpua_detect_browser_version('wp-android');
		$code = 'wordpress';
	}
	elseif (preg_match('/wp-blackberry/i', $useragent))
	{
		$link = 'http://blackberry.wordpress.org/';
		$title = wpua_detect_browser_version('wp-blackberry');
		$code = 'wordpress';
	}
	elseif (preg_match('/wp-iphone/i', $useragent))
	{
		$link = 'http://ios.wordpress.org/';
		$title = wpua_detect_browser_version('wp-iphone');
		$code = 'wordpress';
	}
	elseif (preg_match('/wp-nokia/i', $useragent))
	{
		$link = 'http://nokia.wordpress.org/';
		$title = wpua_detect_browser_version('wp-nokia');
		$code = 'wordpress';
	}
	elseif (preg_match('/wp-webos/i', $useragent))
	{
		$link = 'http://webos.wordpress.org/';
		$title = wpua_detect_browser_version('wp-webos');
		$code = 'wordpress';
	}
	elseif (preg_match('/wp-windowsphone/i', $useragent))
	{
		$link = 'http://windowsphone.wordpress.org/';
		$title = wpua_detect_browser_version('wp-windowsphone');
		$code = 'wordpress';
	}
	elseif (preg_match('/Wyzo/i', $useragent))
	{
		$link = 'http://www.wyzo.com/';
		$title = wpua_detect_browser_version('Wyzo');
		$code = 'Wyzo';
	}
	elseif (preg_match('/X-Smiles/i', $useragent))
	{
		$link = 'http://www.xsmiles.org/';
		$title = wpua_detect_browser_version('X-Smiles');
		$code = 'x-smiles';
	}
	elseif (preg_match('/Xiino/i', $useragent))
	{
		$link = '#';
		$title = wpua_detect_browser_version('Xiino');
		$code = 'null';
	}
	elseif (preg_match('/YaBrowser/i', $useragent))
	{
		$link = 'http://browser.yandex.com/';
		$title = 'Yandex '.wpua_detect_browser_version('Browser');
		$code = 'yandex';
	}
	elseif (preg_match('/YRCWeblink/i', $useragent))
	{
		$link = 'http://weblink.justyrc.com/';
		$title = 'YRC '.wpua_detect_browser_version('Weblink');
		$code = 'yrcweblink';
	}
	elseif (preg_match('/zBrowser/i', $useragent))
	{
		$link = 'http://sites.google.com/site/zeromusparadoxe01/zbrowser';
		$title = wpua_detect_browser_version('zBrowser');
		$code = 'zbrowser';
	}
	elseif (preg_match('/ZipZap/i', $useragent))
	{
		$link = 'http://www.zipzaphome.com/';
		$title = wpua_detect_browser_version('ZipZap');
		$code = 'zipzap';
	}

	// Pulled out of order to help ensure better detection for above browsers
	elseif (preg_match('/ABrowse/i', $useragent))
	{
		$link = 'http://abrowse.sourceforge.net/';
		$title = wpua_detect_browser_version('ABrowse');
		$code = 'abrowse';
	}
	elseif (preg_match('/Edge/i', $useragent)
		&& preg_match('/Chrome/i', $useragent)
		&& preg_match('/Safari/i', $useragent))
	{
		$link = 'http://en.wikipedia.org/wiki/Microsoft_Edge';
		$title = 'Microsoft '.wpua_detect_browser_version('Edge');
		$code = 'msedge12';
	}
	elseif (preg_match('/Chrome/i', $useragent))
	{
		$link = 'http://google.com/chrome/';
		$title = 'Google '.wpua_detect_browser_version('Chrome');
		$code = 'chrome';
	}
	elseif (preg_match('/Safari/i', $useragent)
		&& !preg_match('/Nokia/i', $useragent))
	{
		$link = 'http://www.apple.com/safari/';
		$title = 'Safari';

		if (preg_match('/Version/i', $useragent))
		{
			$title = wpua_detect_browser_version('Safari');
		}

		if (preg_match('/Mobile Safari/i', $useragent))
		{
			$title = 'Mobile '.$title;
		}

		$code = 'safari';
	}
	elseif (preg_match('/Nokia/i', $useragent))
	{
		$link = 'http://www.nokia.com/browser';
		$title = 'Nokia Web Browser';
		$code = 'maemo';
	}
	elseif (preg_match('/Firefox/i', $useragent))
	{
		$link = 'http://www.mozilla.org/';
		$title = wpua_detect_browser_version('Firefox');
		$code = 'firefox';
	}
	elseif (preg_match('/MSIE/i', $useragent) || preg_match('/Trident/i', $useragent))
	{
		$link = 'http://www.microsoft.com/windows/products/winfamily/ie/default.mspx';
		$title = 'Internet Explorer'.wpua_detect_browser_version('MSIE');

		if (preg_match('/MSIE[\ |\/]?([.0-9a-zA-Z]+)/i', $useragent, $regmatch))
		{
			// We have IE10 or older
		}
		elseif (preg_match('/\ rv:([.0-9a-zA-Z]+)/i', $useragent, $regmatch))
		{
			// We have IE11 or newer
		}


		if ($regmatch[1] >= 10)
		{
			$code = 'msie10';
		}
		elseif ($regmatch[1] >= 9)
		{
			$code = 'msie9';
		}
		elseif ($regmatch[1] >= 7)
		{
			// also ie8
			$code = 'msie7';
		}
		elseif ($regmatch[1] >= 6)
		{
			$code = 'msie6';
		}
		elseif ($regmatch[1] >= 4)
		{
			// also ie5
			$code = 'msie4';
		}
		elseif ($regmatch[1] >= 3)
		{
			$code = 'msie3';
		}
		elseif ($regmatch[1] >= 2)
		{
			$code = 'msie2';
		}
		elseif ($regmatch[1] >= 1)
		{
			$code = 'msie1';
		}
		else
		{
			$code = 'msie';
		}
	}
	elseif (preg_match('/Mozilla/i', $useragent))
	{
		$link = 'http://www.mozilla.org/';
		$title = 'Mozilla Compatible';

		if (preg_match('/rv:([.0-9a-zA-Z]+)/i', $useragent, $regmatch))
		{
			$title = 'Mozilla '.$regmatch[1];
		}

		$code = 'mozilla';
	}

	// No Web browser match
	else
	{
		$link = '#';
		$title = 'Unknown';
		$code = 'null';
	}

	return wpua_get_icon_text($link, $title, $code, '/net/');
}

?>
