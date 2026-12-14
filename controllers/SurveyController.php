<?php

namespace app\controllers;

use Yii;
use app\models\Survey;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use app\models\Answer;
use app\models\Question;

class SurveyController extends Controller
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

    public function actionIndex()
    {
        $surveys = Survey::find()
            ->orderBy(['created_at' => SORT_DESC])
            ->all();

        $completedSurveyIds = [];

        if (!Yii::$app->user->identity->isAdmin()) {
            $answeredQuestionIds = Answer::find()
                ->select('question_id')
                ->where(['user_id' => Yii::$app->user->id])
                ->column();

            if (!empty($answeredQuestionIds)) {
                $completedSurveyIds = Question::find()
                    ->select('survey_id')
                    ->where(['id' => $answeredQuestionIds])
                    ->distinct()
                    ->column();
            }

            $availableSurveys = [];

            foreach ($surveys as $survey) {
                if ($survey->isAvailable()) {
                    $availableSurveys[] = $survey;
                }
            }

            $surveys = $availableSurveys;
        }

        return $this->render('index', [
            'surveys' => $surveys,
            'completedSurveyIds' => $completedSurveyIds,
        ]);
    }

    public function actionView($id)
    {
        $survey = $this->findModel($id);

        if (
            !Yii::$app->user->identity->isAdmin() &&
            !$survey->isAvailable()
        ) {
            Yii::$app->session->setFlash(
                'error',
                'Этот опрос сейчас недоступен.'
            );

            return $this->redirect(['index']);
        }

        $questions = $survey->getQuestions()->all();
        $isCompleted = false;

        if (!Yii::$app->user->identity->isAdmin()) {
            $questionIds = Question::find()
                ->select('id')
                ->where(['survey_id' => $survey->id]);

            $isCompleted = Answer::find()
                ->where(['user_id' => Yii::$app->user->id])
                ->andWhere(['question_id' => $questionIds])
                ->exists();
        }

        return $this->render('view', [
            'survey' => $survey,
            'questions' => $questions,
            'isCompleted' => $isCompleted,
        ]);
    }

    public function actionCreate()
    {
        $this->requireAdmin();

        $model = new Survey();

        if (
            $model->load(Yii::$app->request->post()) &&
            $model->validate()
        ) {
            if (!$this->validateDateRange($model)) {
                return $this->render('create', [
                    'model' => $model,
                ]);
            }

            $model->created_at = date('Y-m-d H:i:s');
            $model->updated_at = date('Y-m-d H:i:s');

            if ($model->save()) {
                Yii::$app->session->setFlash(
                    'success',
                    'Опрос создан.'
                );

                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $this->requireAdmin();

        $model = $this->findModel($id);

        if (
            $model->load(Yii::$app->request->post()) &&
            $model->validate()
        ) {
            if (!$this->validateDateRange($model)) {
                return $this->render('update', [
                    'model' => $model,
                ]);
            }

            $model->updated_at = date('Y-m-d H:i:s');

            if ($model->save()) {
                Yii::$app->session->setFlash(
                    'success',
                    'Изменения сохранены.'
                );

                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $this->requireAdmin();

        $model = $this->findModel($id);
        $model->delete();

        Yii::$app->session->setFlash(
            'success',
            'Опрос удалён.'
        );

        return $this->redirect(['index']);
    }

    private function findModel($id)
    {
        $model = Survey::findOne($id);

        if ($model === null) {
            throw new NotFoundHttpException('Опрос не найден.');
        }

        return $model;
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


    private function validateDateRange($model)
    {
        foreach (['start_date', 'end_date'] as $attribute) {
            if ($model->$attribute === '') {
                $model->$attribute = null;
            } elseif (!empty($model->$attribute)) {
                $model->$attribute = str_replace(
                    'T',
                    ' ',
                    $model->$attribute
                );

                if (strlen($model->$attribute) === 16) {
                    $model->$attribute .= ':00';
                }

                if (strtotime($model->$attribute) === false) {
                    $model->addError(
                        $attribute,
                        'Указана некорректная дата.'
                    );

                    return false;
                }
            }
        }

        if (
            !empty($model->start_date) &&
            !empty($model->end_date) &&
            strtotime($model->start_date) > strtotime($model->end_date)
        ) {
            $model->addError(
                'end_date',
                'Дата окончания не может быть раньше даты начала.'
            );

            return false;
        }

        return true;
    }
}
