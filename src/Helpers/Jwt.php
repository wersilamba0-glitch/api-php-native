<?php
namespace Src\Helpers;
class Jwt{
    public static function base64url($d){ return rtrim(strtr(base64_encode($d), '+/', '-_'), '='); }
    public static function sign(array $payload, string $secret, string $alg='HS256'){
        $alg=['HS256'=>'sha256'];
        $head=['typ'=>'JWT', 'alg'=>$alg];
        $seg[] = self::base64url(json_encode($head));
        $seg[] = self::base64url(json_encode($payload));
        $sig = hash_hmac($alg, implode('.', $seg), $secret, true);
        $seg[] = self::base64url($sig);
        return implode('.', $seg);
    }
    public static function verify(string $jwt, string $secret){
        $p=explode('.', $jwt); if(count($p)!=3) return null; [$h, $b, $s]=$p;
        $chk=hash_hmac('sha256', "$h.$b", $secret, true);
        if(!hash_equals($chk, base64_decode(strtr($s, '-_', '+/')))) return null;
        $pl=json_decode(base64_decode(strtr($b, '-_', '+/')), true);
        if(isset($pl['exp']) && time()>$pl['exp']) return null; return $pl;
    }
}
