<?php
namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

 
class JwtFilter implements FilterInterface
{
  public function before(RequestInterface $request, $arguments = null)
  {
    $header = $request->getHeaderLine('Authorization'); // récupère de Header Authorization
 

    // Vérifie si le header Authorization est présent

    if (empty($header)) {

      return service('response')

        ->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED)

        ->setJSON(['status' => 'error', 'message' => 'Jeton d\'authentification manquant']);

    }

 

    // Il est présent on vérifie son format, qui doit être de la forme "Bearer <token>"

    if (preg_match('/Bearer\s(\S+)/', $header, $matches)) {

      $token = $matches[1]; // $matches[1]  = ce qui a été capturé par la première paire de parenthèses,

      // = le jeton : eyJhbGciOiJIUzI1Ni... sans le mot "Bearer" ni l'espace (\s)

      // (\S : tout caractère autre qu'espace, + : répété une ou plusieures fois)

      try {

        $key = getenv('JWT_SECRET'); // clé stockée dans .env

        // Décodage et vérification de la signature du token

        $retourDecodage = JWT::decode($token, newKey($key, 'HS256'));

        return; // sortie  = le décodage c'est bien passé !

      } catch (Exception $e) { // erreur décodage !

        return service('response')

          ->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED)

          ->setJSON(['status' => 'error', 'message' => 'Jeton invalide ou expiré : ' . $e->getMessage()]);

      }

    }

 

    return service('response') // exécuté SI preg_match('/Bearer\s(\S+)/', $header, $matches) == FAUX !

      ->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED)

      ->setJSON(['status' => 'error', 'message' => 'Format de jeton incorrect']);

  }

 

  public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)

  {

    // Rien à faire après

  }

} 