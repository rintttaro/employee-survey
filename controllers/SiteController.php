<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\SignupForm;

class SiteController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['login', 'signup', 'logout'],
                'rules' => [
                    [
                        'actions' => ['login', 'signup'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        return $this->redirect(['survey/index']);
    }

    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['survey/index']);
        }

        $model = new LoginForm();

        if (
            $model->load(Yii::$app->request->post()) &&
            $model->login()
        ) {
            return $this->goBack();
        }

        return $this->render('login', [
            'model' => $model,
        ]);
    }


    public function actionSignup()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['/survey/index']);
        }

        $model = new SignupForm();

        if ($model->load(Yii::$app->request->post())) {
            $user = $model->signup();

            if ($user !== null) {
                Yii::$app->user->login($user);

                Yii::$app->session->setFlash(
                    'success',
                    'Регистрация прошла успешно!'
                );

                return $this->redirect(['/survey/index']);
            }
        }

        return $this->render('signup', [
            'model' => $model,
        ]);
    }


    public function actionError()
    {
        $exception = Yii::$app->errorHandler->exception;

        if ($exception !== null) {
            $statusCode = $exception instanceof \yii\web\HttpException
                ? $exception->statusCode
                : 500;

            $message = $statusCode === 403
                ? 'У вас недостаточно прав для просмотра этой страницы.'
                : 'При обработке запроса произошла ошибка.';

            Yii::$app->response->statusCode = $statusCode;

            return $this->render('error', [
                'name' => $statusCode === 403
                    ? 'Доступ запрещён'
                    : 'Ошибка',
                'message' => $message,
                'statusCode' => $statusCode,
            ]);
        }

        return $this->redirect(['/survey/index']);
    }

    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->redirect(['site/login']);
    }
}
