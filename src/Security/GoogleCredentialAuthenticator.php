<?php

namespace App\Security;

use App\Entity\Kleap\User;
use App\Entity\RefreshToken;
use App\Repository\Kleap\RefreshTokenRepository;
use App\Repository\Kleap\UserRepository;
use App\Services\Google\GoogleOauthService;
use App\Services\UserService;
use Lexik\Bundle\JWTAuthenticationBundle\Security\Http\Authentication\AuthenticationSuccessHandler;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\Authenticator\Passport\SelfValidatingPassport;

class GoogleCredentialAuthenticator extends AbstractAuthenticator
{
    public function __construct(
        private readonly GoogleOauthService $googleOauthService,
        private readonly UserService $userService,
        private readonly AuthenticationSuccessHandler $successHandler,
        private readonly RefreshTokenRepository $refreshTokenRepository,
        private readonly UserRepository $userRepository,
    ) {
    }

    /**
     * Called on every request to decide if this authenticator should be
     * used for the request. Returning `false` will cause this authenticator
     * to be skipped.
     */
    public function supports(Request $request): ?bool
    {
        if (! $request->isMethod(Request::METHOD_POST)) {
            return false;
        }

        return $request->attributes->get('_route') === 'api_login_google';
    }

    public function authenticate(Request $request): Passport
    {
        $data = $request->getPayload()->all();
        $isValid = $this->googleOauthService->getUserFromConnection($data['id_token']);
        if (! $isValid) {
            throw new AuthenticationException('User credentials not valid', Response::HTTP_FORBIDDEN);
        }

        $data = array_merge($isValid, $data);

        $email   = $data['email'];
        $user = $this->userRepository->findByEmail($email);

        if ($user instanceof User && $user->getProvider() && $user->getProvider() !== 'google') {
            throw new AuthenticationException('User already exists', Response::HTTP_FORBIDDEN);
        }

        if ($user && !$user->getProvider()) {
            $user->setProvider('google');
            $this->userRepository->save($user);
        }

        return new SelfValidatingPassport(
            new UserBadge($email, function () use ($email, $data) {

                // have they logged in with Google before? Easy!
                return $this->userService->getOrCreateUser($email, $data['name'], $data);
            })
        );
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        $bodyData = json_decode($request->getContent(), true);
        if (!$this->refreshTokenRepository->findOneBy(['refreshToken' => $bodyData['refresh_token']])) {
            $this->refreshTokenRepository->save(RefreshToken::createForUserWithTtl($bodyData['refresh_token'], $token->getUser(), 86400));
        }
// on success, let the request continue
        return $this->successHandler->handleAuthenticationSuccess($token->getUser());
    }

    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response
    {
        $data = [
            'message' => strtr($exception->getMessageKey(), $exception->getMessageData())

// translate this message once i18 lib is handled in the back
// $this->translator->trans($exception->getMessageKey(), $exception->getMessageData())
        ];

        return new JsonResponse($data, Response::HTTP_FORBIDDEN);
    }
}
