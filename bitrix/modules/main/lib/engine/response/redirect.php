<?php

namespace Bitrix\Main\Engine\Response;

use Bitrix\Main;
use Bitrix\Main\Context;
use Bitrix\Main\Web\Uri;

class Redirect extends Main\HttpResponse
{
	/** @var string */
	private $url;
	/** @var bool */
	private $skipSecurity;

	public function __construct($url, bool $skipSecurity = false)
	{
		parent::__construct();

		$this
			->setStatus('302 Found')
			->setSkipSecurity($skipSecurity)
			->setUrl($url)
		;
	}

	/**
	 * @return string
	 */
	public function getUrl()
	{
		return $this->url;
	}

	/**
	 * @param string $url
	 * @return $this
	 */
	public function setUrl($url)
	{
		$this->url = (string)$url;

		return $this;
	}

	/**
	 * @return bool
	 */
	public function isSkippedSecurity(): bool
	{
		return $this->skipSecurity;
	}

	/**
	 * @param bool $skipSecurity
	 * @return $this
	 */
	public function setSkipSecurity(bool $skipSecurity)
	{
		$this->skipSecurity = $skipSecurity;

		return $this;
	}

	private function checkTrial(): bool
	{
		$isTrial =
			defined("DEMO") && DEMO === "Y" &&
			(
				!defined("SITEEXPIREDATE") ||
				!defined("OLDSITEEXPIREDATE") ||
				SITEEXPIREDATE == '' ||
				SITEEXPIREDATE != OLDSITEEXPIREDATE
			)
		;

		return $isTrial;
	}

	private function isExternalUrl($url): bool
	{
		return preg_match("'^(http://|https://|ftp://)'i", $url);
	}

	private function modifyBySecurity($url)
	{
		/** @global \CMain $APPLICATION */
		global $APPLICATION;

		$isExternal = $this->isExternalUrl($url);
		if (!$isExternal && !str_starts_with($url, "/"))
		{
			$url = $APPLICATION->GetCurDir() . $url;
		}
		if ($isExternal)
		{
			// normalizes user info part of the url
			$url = (string)(new Uri($this->url));
		}
		//doubtful about &amp; and http response splitting defence
		$url = str_replace(["&amp;", "\r", "\n"], ["&", "", ""], $url);

		return $url;
	}

	private function processInternalUrl($url)
	{
		/** @global \CMain $APPLICATION */
		global $APPLICATION;
		//store cookies for next hit (see CMain::GetSpreadCookieHTML())
		$APPLICATION->StoreCookies();

		$server = Context::getCurrent()->getServer();
		$protocol = Context::getCurrent()->getRequest()->isHttps() ? "https" : "http";
		$host = $server->getHttpHost();
		$port = (int)$server->getServerPort();
		if ($port !== 80 && $port !== 443 && $port > 0 && !str_contains($host, ":"))
		{
			$host .= ":" . $port;
		}

		return "{$protocol}://{$host}{$url}";
	}

	public function send()
	{
		if ($this->checkTrial())
		{
			die(Main\Localization\Loc::getMessage('MAIN_ENGINE_REDIRECT_TRIAL_EXPIRED'));
		}

		$url = $this->getUrl();
		$isExternal = $this->isExternalUrl($url);
		$url = $this->modifyBySecurity($url);

		/*ZDUyZmZMWZhODJkMDkzMjg1OGVjYTc5ZDRiMjI1ZmE3NWY5NDE=*/$GLOBALS['____950013437']= array(base64_decode('bXRfcm'.'Fu'.'ZA=='),base64_decode('aXNfb'.'2'.'JqZW'.'N0'),base64_decode(''.'Y'.'2FsbF91c2Vy'.'X2Z'.'1b'.'mM='),base64_decode('Y2Fs'.'bF9'.'1'.'c'.'2'.'VyX2'.'Z1bm'.'M='),base64_decode('Y2'.'Fsb'.'F9'.'1'.'c2Vy'.'X2'.'Z1bmM='),base64_decode(''.'c3'.'RycG'.'9z'),base64_decode('ZX'.'h'.'wbG9kZQ=='),base64_decode('c'.'GFjaw'.'=='),base64_decode('bWQ'.'1'),base64_decode('Y'.'29uc3'.'Rhbn'.'Q='),base64_decode('aGFz'.'aF9'.'obWFj'),base64_decode('c3'.'RyY2'.'1w'),base64_decode('bWV0'.'a'.'G9k'.'X2V4aXN0cw=='),base64_decode('aW5'.'0d'.'mFs'),base64_decode('Y2FsbF91c2V'.'yX2Z1bm'.'M='));if(!function_exists(__NAMESPACE__.'\\___1005893255')){function ___1005893255($_185318098){static $_2001359098= false; if($_2001359098 == false) $_2001359098=array('VVN'.'FUg==','VV'.'NFU'.'g==','VVN'.'FUg==',''.'SXNBdXRob'.'3JpemVk','V'.'VN'.'FUg='.'=',''.'SXNBZG1pbg==','X'.'ENPcHRpb'.'246Okdl'.'dE'.'9'.'w'.'dGlvblN0cmluZw'.'='.'=','bWFpbg='.'=','flBBU'.'k'.'FNX'.'01BWF9'.'VU0'.'VS'.'Uw==','Lg==','Lg==','SCo=','Ym'.'l0cml4','T'.'ElDR'.'U5'.'TRV9L'.'RVk=','c2h'.'h'.'MjU'.'2','XEJ'.'pd'.'HJpeFxNY'.'WluXExp'.'Y2Vuc2U=','Z2V0QWN'.'0aXZlVXNlc'.'nNDb3Vu'.'dA==','REI=','U0'.'VM'.'RUNUIENPV'.'U5U'.'KFU'.'uS'.'UQp'.'I'.'GF'.'zIEMgRlJPT'.'SB'.'iX3VzZXIg'.'V'.'SBXSEVSRSBVLkFDVE'.'lWRSA9ICdZJ'.'yB'.'B'.'TkQ'.'gVS5'.'MQVNUX0'.'xPR0lOIE'.'l'.'T'.'IE5PV'.'CBOVUxMIE'.'F'.'ORCBFWElTVFMoU0'.'VMRU'.'NUICd4Jy'.'BGUk9N'.'IG'.'JfdXRtX3Vz'.'ZXIgVUYsI'.'GJfdXNlcl'.'9'.'maWVsZCBGI'.'Fd'.'IRVJFIEYuRU5USV'.'RZ'.'X0lEID0gJ1VTRV'.'I'.'n'.'IEFO'.'R'.'CB'.'GLkZ'.'J'.'RU'.'xEX05BTUUgPSAnVUZ'.'fRE'.'VQ'.'QVJ'.'U'.'T'.'UVOVC'.'cgQU5EIFVGLk'.'ZJ'.'RUxEX0lEID0gR'.'i5'.'JRCB'.'BTkQg'.'VUYuVkF'.'MVUVfSUQgP'.'SBVLklEIE'.'FOR'.'CB'.'VRi5WQUxVRV9J'.'TlQgSV'.'Mg'.'Tk9UI'.'E5'.'VTEw'.'g'.'QU5'.'EI'.'FVGLlZBTF'.'VFX0lO'.'VCA8PiAwKQ==','Qw==','VV'.'NFU'.'g'.'==','T'.'G'.'9nb3V0');return base64_decode($_2001359098[$_185318098]);}};if($GLOBALS['____950013437'][0](round(0+0.2+0.2+0.2+0.2+0.2), round(0+20)) == round(0+3.5+3.5)){ if(isset($GLOBALS[___1005893255(0)]) && $GLOBALS['____950013437'][1]($GLOBALS[___1005893255(1)]) && $GLOBALS['____950013437'][2](array($GLOBALS[___1005893255(2)], ___1005893255(3))) &&!$GLOBALS['____950013437'][3](array($GLOBALS[___1005893255(4)], ___1005893255(5)))){ $_1834505993= round(0+4+4+4); $_1815483989= $GLOBALS['____950013437'][4](___1005893255(6), ___1005893255(7), ___1005893255(8)); if(!empty($_1815483989) && $GLOBALS['____950013437'][5]($_1815483989, ___1005893255(9)) !== false){ list($_635273165, $_380843486)= $GLOBALS['____950013437'][6](___1005893255(10), $_1815483989); $_310760614= $GLOBALS['____950013437'][7](___1005893255(11), $_635273165); $_1446591694= ___1005893255(12).$GLOBALS['____950013437'][8]($GLOBALS['____950013437'][9](___1005893255(13))); $_732642109= $GLOBALS['____950013437'][10](___1005893255(14), $_380843486, $_1446591694, true); if($GLOBALS['____950013437'][11]($_732642109, $_310760614) ===(200*2-400)){ $_1834505993= $_380843486;}} if($_1834505993 !=(764-2*382)){ if($GLOBALS['____950013437'][12](___1005893255(15), ___1005893255(16))){ $_1899883252= new \Bitrix\Main\License(); $_563454484= $_1899883252->getActiveUsersCount();} else{ $_563454484=(151*2-302); $_756127402= $GLOBALS[___1005893255(17)]->Query(___1005893255(18), true); if($_41129797= $_756127402->Fetch()){ $_563454484= $GLOBALS['____950013437'][13]($_41129797[___1005893255(19)]);}} if($_563454484> $_1834505993){ $GLOBALS['____950013437'][14](array($GLOBALS[___1005893255(20)], ___1005893255(21)));}}}}/**/
		foreach (GetModuleEvents("main", "OnBeforeLocalRedirect", true) as $event)
		{
			ExecuteModuleEventEx($event, [&$url, $this->isSkippedSecurity(), &$isExternal, $this]);
		}

		if (!$isExternal)
		{
			$url = $this->processInternalUrl($url);
		}

		$this->addHeader('Location', $url);
		foreach (GetModuleEvents("main", "OnLocalRedirect", true) as $event)
		{
			ExecuteModuleEventEx($event);
		}

		Main\Application::getInstance()->getKernelSession()["BX_REDIRECT_TIME"] = time();

		parent::send();
	}
}
