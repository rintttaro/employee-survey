<?php

namespace app\controllers;

use Yii;
use app\models\Question;
use app\models\Survey;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

class QuestionController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex($surveyId)
    {
        $this->requireAdmin();

        $survey = $this->findSurvey($surveyId);

        $questions = Question::find()
            ->where(['survey_id' => $survey->id])
            ->all();

        return $this->render('index', [
            'survey' => $survey,
            'questions' => $questions,
        ]);
    }

    public function actionCreate($surveyId)
    {
        $this->requireAdmin();

        $survey = $this->findSurvey($surveyId);
        $model = new Question();
        $model->survey_id = $survey->id;

        if ($model->load(Yii::$app->request->post())) {
            // Вопрос создаётся именно для выбранного опроса.
            $model->survey_id = $survey->id;

            if ($model->save()) {
                Yii::$app->session->setFlash(
                    'success',
                    'Вопрос добавлен.'
                );

                return $this->redirect([
                    'index',
                    'surveyId' => $survey->id,
                ]);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'survey' => $survey,
        ]);
    }

    public function actionUpdate($id)
    {
        $this->requireAdmin();

        $model = $this->findModel($id);
        $surveyId = $model->survey_id;

        if ($model->load(Yii::$app->request->post())) {
            // Не позволяем перенести вопрос в другой опрос через POST.
            $model->survey_id = $surveyId;

            if ($model->save()) {
                Yii::$app->session->setFlash(
                    'success',
                    'Вопрос изменён.'
                );

                return $this->redirect([
                    'index',
                    'surveyId' => $surveyId,
                ]);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'survey' => $this->findSurvey($surveyId),
        ]);
    }

    public function actionDelete($id)
    {
        $this->requireAdmin();

        $model = $this->findModel($id);
        $surveyId = $model->survey_id;

        $model->delete();

        Yii::$app->session->setFlash(
            'success',
            'Вопрос удалён.'
        );

        return $this->redirect([
            'index',
            'surveyId' => $surveyId,
        ]);
    }

    private function findModel($id)
    {
        $model = Question::findOne($id);

        if ($model === null) {
            throw new NotFoundHttpException('Вопрос не найден.');
        }

        return $model;
    }

    private function findSurvey($id)
    {
        $survey = Survey::findOne($id);

        if ($survey === null) {
            throw new NotFoundHttpException('Опрос не найден.');
        }

        return $survey;
    }

    private function requireAdmin()
    {
        if (
            Yii::$app->user->isGuest ||
            !Yii::$app->user->identity->isAdmin()
        ) {
            throw new ForbiddenHttpException(
                'Недостаточно прав для выполнения действия.'
            );
        }
    }
}
