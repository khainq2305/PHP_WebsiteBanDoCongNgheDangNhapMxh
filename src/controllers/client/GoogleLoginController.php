<?php

namespace src\controllers\client;

use Google\Service\Oauth2;
use Google_Service;
use src\models\Client\LoginGoogleModel;
use src\models\Client\UserModel;

class GoogleLoginController
{

    private $client;
    private $LoginGoogleModel;
    private $UserModel;
    public function __construct()
    {
        $this->UserModel = new UserModel();
        $this->LoginGoogleModel = new LoginGoogleModel();
        $this->client = new \Google\Client();
        $this->client->setAuthConfig($_ENV['SECRET_PATH']);
        $this->client->setRedirectUri($_ENV['REDIRECT']);
        $this->client->addScope(\Google\Service\Oauth2::USERINFO_EMAIL);
        $this->client->addScope(\Google\Service\Oauth2::USERINFO_PROFILE);
    }

    public function login()
    {
        $authUrl = $this->client->createAuthUrl();
        header('Location: ' . $authUrl);
    }

    public function access()
    {
        if (isset($_GET['code'])) {
            $token = $this->client->fetchAccessTokenWithAuthCode($_GET['code']);
            $this->client->setAccessToken($token['access_token']);
            $oAuth = new \Google\Service\Oauth2($this->client);
            $accountInfo = $oAuth->userinfo->get();
            $_SESSION['access_token'] = $token['access_token'];
            $existedUser = $this->LoginGoogleModel->checkUser($accountInfo->getId());
            if ($existedUser > 0) {

                $googleId = $accountInfo->getId;
                $data = [
                    'google_id' => $accountInfo->getId(),
                    'email' => $accountInfo->getEmail(),
                    'username' => $accountInfo->getName(),
                ];
                $this->LoginGoogleModel->updateUser($googleId, $data);
            } else {

                $data = [
                    'google_id' => $accountInfo->getId(),
                    'email' => $accountInfo->getEmail(),
                    'username' => $accountInfo->getName(),
                ];
                $this->LoginGoogleModel->createUser($data);
            }

            $dataUser = $this->UserModel->getOneUserByGoogleId($accountInfo->getId());
            $_SESSION['User']['google_id'] = $accountInfo->getId();
            $_SESSION['User']['username'] = $dataUser['username'];
            $_SESSION['User']['id'] = $dataUser['id'];
            $_SESSION['User']['role'] = $dataUser['role'];
            header('Location: ?url=home');
        } else {
            header('Location: ?url=login');
        }
    }




}
