<?php

namespace App;

use App\Models\Site;
use App\Rules\Password;
use Illuminate\Support\Str;
use Imagick;
use ImagickDraw;
use ImagickPixel;
use JetBrains\PhpStorm\Pure;
use matthieumastadenis\couleur\colors\HexRgb;
use Stancl\Tenancy\Database\Models\Domain;

class Hype
{
    public static array $flags = [
        ["Pride", "Lesbian", "Bisexual", "Transgender", "Pansexual", "Genderfluid", "NonBinary", "Agender", "Aromantic", "Intersex", "Asexual", "CSSource"],
        ["DZ", "AO", "BJ", "BW", "BF", "BI", "CM", "CV", "CF", "TD", "CD", "DJ", "EG", "GQ", "ER", "ET", "GA", "GM", "GH", "GN", "GW", "CI", "KE", "LS", "LR", "LY", "MG", "MW", "ML", "MR", "MU", "YT", "MA", "MZ", "NA", "NE", "NG", "CG", "RE", "RW", "SH", "ST", "SN", "SC", "SL", "SO", "ZA", "SS", "SD", "SR", "SZ", "TG", "TN", "UG", "TZ", "EH", "YE", "ZM", "ZW"],
        ["AI", "AG", "AR", "AW", "BS", "BB", "BQ", "BZ", "BM", "BO", "VG", "BR", "CA", "KY", "CL", "CO", "KM", "CR", "CU", "CW", "DM", "DO", "EC", "SV", "FK", "GF", "GL", "GD", "GP", "GT", "GY", "HT", "HN", "JM", "MQ", "MX", "MS", "NI", "PA", "PY", "PE", "PR", "BL", "KN", "LC", "PM", "VC", "SX", "TT", "TC", "US", "VI", "UY", "VE"],
        ["AB", "AF", "AZ", "BD", "BT", "BN", "KH", "CN", "GE", "HK", "IN", "ID", "JP", "KZ", "LA", "MO", "MY", "MV", "MN", "MM", "NP", "KP", "MP", "PW", "PG", "PH", "SG", "KR", "LK", "TW", "TJ", "TH", "TL", "TM", "VN"],
        ["AX", "AL", "AD", "AM", "AT", "BY", "BE", "BA", "BG", "HR", "CY", "CZ", "DK", "EE", "FO", "FI", "FR", "DE", "GI", "GR", "GG", "HU", "IS", "IE", "IM", "IT", "JE", "XK", "LV", "LI", "LT", "LU", "MT", "MD", "MC", "ME", "NL", "MK", "NO", "PL", "PT", "RO", "RU", "SM", "RS", "SK", "SI", "ES", "SE", "CH", "TR", "UA", "GB", "VA"],
        ["BH", "IR", "IQ", "IL", "KW", "JO", "KG", "LB", "OM", "PK", "PS", "QA", "SA", "SY", "AE", "UZ"],
        ["AS", "AU", "CX", "CC", "CK", "FJ", "PF", "GU", "KI", "MH", "FM", "NC", "NZ", "NR", "NU", "NF", "WS", "SB", "TK", "TO", "TV", "VU", "WF"],
        ["EU", "JR"]
    ];

    public static array $sites = [
        'soundodger' => '',
        'dash' => '',
        'impossible' => '',
        'snail' => '',
    ];

    /**
     * Get the validation rules used to validate passwords.
     *
     * @return array
     */
    #[Pure]
    public static function passwordRules(): array
    {
        return ['required', 'string', new Password, 'confirmed'];
    }

    public static function getMainDomains()
    {
        $list = [];
        $domains = Domain::all()->keyBy('id');

        foreach (Site::all() as $site) $list[] = $domains[$site->main_domain]->domain;

        return $list;
    }

    /**
     * Returns what subsite of a tenant the request is on (none, wiki, profiles)
     *
     * @return string|null
     */
    public static function getSubsite(): ?string
    {
        $subsite = null;

        if (request()->host() === parse_url(config('app.domains.wiki'), PHP_URL_HOST)) $subsite = 'wiki';

        return $subsite;
    }

    public static function isSubsite(): ?string
    {
        $subsites = [
            parse_url(config('app.domains.wiki'), PHP_URL_HOST),
        ];

        return in_array(request()->host(), $subsites);
    }

    public static function getTenantMainDomain()
    {
        foreach (tenant()->domains as $domain) {
            if ($domain->id === tenant()->main_domain) return $domain;
        }

        return null;
    }

    /**
     * @throws \ImagickException
     * @throws \ImagickDrawException
     */
    public static function generateAvatar(string $name): Imagick
    {
        $initials = strtoupper(substr($name, 0, 2));

        $image = new Imagick();
        $draw = new ImagickDraw();

        srand(crc32($name));

        // brat: #8ACE00 two_factor
        $bg = new HexRgb('ff', 'de', 'ad');

        // convert to oklab rotate hue than convert back to closest css color then hex string
        $bg = $bg->toOkLch()->change(hue: rand(0, 360))->toCss()->toHexRgb()->stringify();

        $image->newImage(250, 250, $bg);
        $image->setImageFormat('jpg');
        $image->setImageCompressionQuality(90);

        $draw->setGravity(Imagick::GRAVITY_CENTER);
        $draw->setFont('Helvetica');
        $draw->setFontSize(105);
        $draw->setFillColor(new ImagickPixel());
        $image->annotateImage($draw, 0, 0, 0, $initials);

        return $image;
    }
}
