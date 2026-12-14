<?php

namespace app\controllers;

use Yii;
use app\models\Answer;
use app\models\Question;
use app\models\Survey;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\AccessControl;
use yii\db\IntegrityException;

class AnswerController extends Controller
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
        ];
    }

    public function actionIndex()
    {
        if (Yii::$app->user->identity->isAdmin()) {
            $surveys = Survey::find()
                ->orderBy(['created_at' => SORT_DESC])
                ->all();

            return $this->render('index', [
                'surveys' => $surveys,
            ]);
        }

        return $this->redirect(['my-answers']);
    }

    public function actionSubmit($surveyId)
    {
        $this->requireEmployee();

        $survey = $this->findSurvey($surveyId);

        if (!$survey->isAvailable()) {
            Yii::$app->session->setFlash(
                'error',
                'Этот опрос сейчас недоступен.'
            );

            return $this->redirect(['survey/index']);
        }

        $questions = Question::find()
            ->where(['survey_id' => $survey->id])
            ->orderBy(['id' => SORT_ASC])
            ->all();

        if (empty($questions)) {
            Yii::$app->session->setFlash(
                'error',
                'В этом опросе пока нет вопросов.'
            );

            return $this->redirect([
                'survey/view',
                'id' => $survey->id,
            ]);
        }

        foreach ($questions as $question) {
            if (
                $question->type === 'single_choice' &&
                count($question->getOptionsList()) < 2
            ) {
                Yii::$app->session->setFlash(
                    'error',
                    'Опрос временно недоступен: у одного из вопросов не настроены варианты ответа.'
                );

                return $this->redirect([
                    'survey/view',
                    'id' => $survey->id,
                ]);
            }
        }

        $userId = Yii::$app->user->id;
        $questionIds = Question::find()
            ->select('id')
            ->where(['survey_id' => $survey->id]);

        $alreadySubmitted = Answer::find()
            ->where(['user_id' => $userId])
            ->andWhere(['question_id' => $questionIds])
            ->exists();

        if ($alreadySubmitted) {
            Yii::$app->session->setFlash(
                'info',
                'Вы уже проходили этот опрос. Здесь можно посмотреть свои ответы.'
            );

            return $this->redirect([
                'my-answers',
                'surveyId' => $survey->id,
            ]);
        }

        if (!Yii::$app->request->isPost) {
            return $this->render('submit', [
                'survey' => $survey,
                'questions' => $questions,
                'postedAnswers' => [],
                'errors' => [],
            ]);
        }

        $userId = Yii::$app->user->id;
        $postedAnswers = Yii::$app->request->post('answers', []);

        if (!is_array($postedAnswers)) {
            $postedAnswers = [];
        }
        $expectedIds = [];

        foreach ($questions as $question) {
            $expectedIds[] = (string) $question->id;
        }

        $receivedIds = array_map('strval', array_keys($postedAnswers));

        sort($expectedIds);
        sort($receivedIds);

        if ($expectedIds !== $receivedIds) {
            return $this->render('submit', [
                'survey' => $survey,
                'questions' => $questions,
                'postedAnswers' => $postedAnswers,
                'errors' => [
                    'Необходимо ответить на каждый вопрос опроса.',
                ],
            ]);
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            foreach ($questions as $question) {
                $value = $postedAnswers[$question->id];

                if (
                    !is_scalar($value) ||
                    !$question->isValidAnswer($value)
                ) {
                    $transaction->rollBack();

                    return $this->render('submit', [
                        'survey' => $survey,
                        'questions' => $questions,
                        'postedAnswers' => $postedAnswers,
                        'errors' => [
                            'Ответьте на каждый вопрос и проверьте выбранные варианты.',
                        ],
                    ]);
                }

                $answer = new Answer();

                $answer->user_id = $userId;
                $answer->question_id = $question->id;
                $answer->answer_value = trim((string) $value);
                $answer->created_at = time();

                if (!$answer->save()) {
                    $transaction->rollBack();

                    $errors = [];

                    foreach ($answer->getErrors() as $messages) {
                        foreach ($messages as $message) {
                            $errors[] = $message;
                        }
                    }

                    return $this->render('submit', [
                        'survey' => $survey,
                        'questions' => $questions,
                        'postedAnswers' => $postedAnswers,
                        'errors' => $errors,
                    ]);
                }
            }

            $transaction->commit();

            Yii::$app->session->setFlash(
                'success',
                'Ваши ответы успешно отправлены.'
            );

            return $this->redirect(['my-answers']);

        } catch (IntegrityException $exception) {
            $transaction->rollBack();

            Yii::$app->session->setFlash(
                'error',
                'Ответы уже были отправлены. Повторное прохождение запрещено.'
            );

            return $this->redirect(['my-answers']);
        } catch (\Throwable $exception) {
            $transaction->rollBack();

            throw $exception;
        }
    }

    public function actionMyAnswers($surveyId = null)
    {
        $this->requireEmployee();

        $query = Answer::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->with(['question.survey'])
            ->orderBy(['created_at' => SORT_DESC]);

        $survey = null;

        if ($surveyId !== null) {
            $survey = Survey::findOne($surveyId);

            if ($survey === null) {
                throw new NotFoundHttpException('Опрос не найден.');
            }

            $questionIds = Question::find()
                ->select('id')
                ->where(['survey_id' => $survey->id]);

            $query->andWhere(['question_id' => $questionIds]);
        }

        $answers = $query->all();

        return $this->render('my-answers', [
            'answers' => $answers,
            'survey' => $survey,
        ]);
    }

    public function actionResults()
    {
        $this->requireAdmin();

        $surveys = Survey::find()
            ->orderBy(['created_at' => SORT_DESC])
            ->all();

        return $this->render('results', [
            'surveys' => $surveys,
        ]);
    }

    public function actionSurveyResults($surveyId)
    {
        $this->requireAdmin();

        $survey = $this->findSurvey($surveyId);

        $questions = Question::find()
            ->where(['survey_id' => $survey->id])
            ->with(['answers.user'])
            ->orderBy(['id' => SORT_ASC])
            ->all();

        return $this->render('survey-results', [
            'survey' => $survey,
            'questions' => $questions,
        ]);
    }

    private function findSurvey($id)
    {
        $survey = Survey::findOne($id);

        if ($survey === null) {
            throw new NotFoundHttpException('Опрос не найден.');
        }

        return $survey;
    }

    private function requireEmployee()
    {
        if (
            Yii::$app->user->isGuest ||
            !Yii::$app->user->identity->isEmployee()
        ) {
            throw new ForbiddenHttpException(
                'Проходить опросы могут только сотрудники.'
            );
        }
    }

    private function requireAdmin()
    {
        if (
            Yii::$app->user->isGuest ||
            !Yii::$app->user->identity->isAdmin()
        ) {
            throw new ForbiddenHttpException(
                'Просматривать результаты может только администратор.'
            );
        }
    }
}
