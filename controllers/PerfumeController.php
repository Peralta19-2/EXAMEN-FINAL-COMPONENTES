<?php

namespace app\controllers;

use Yii;
use app\models\Perfume;
use app\models\PerfumeSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * PerfumeController implements the CRUD actions for Perfume model.
 */
class PerfumeController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['index', 'view', 'create'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                    [
                        'actions' => ['update', 'delete'],
                        'allow' => true,
                        'matchCallback' => function ($rule, $action) {
                            return !Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'admin';
                        },
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all Perfume models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new PerfumeSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Perfume model.
     * @param int $id_perfume Id Perfume
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id_perfume)
    {
        return $this->render('view', [
            'model' => $this->findModel($id_perfume),
        ]);
    }

    /**
     * Creates a new Perfume model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Perfume();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                $image = \yii\web\UploadedFile::getInstance($model, 'foto');
                if ($image) {
                    $fileName = time() . '_' . strtolower(str_replace(' ', '_', $image->baseName)) . '.' . $image->extension;
                    $uploadPath = \Yii::getAlias('@webroot/uploads/');
                    if (!is_dir($uploadPath)) {
                        mkdir($uploadPath, 0777, true);
                    }
                    if ($image->saveAs($uploadPath . $fileName)) {
                        $model->foto = $fileName;
                    }
                }
                if ($model->save()) {
                    return $this->redirect(['view', 'id_perfume' => $model->id_perfume]);
                }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Perfume model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id_perfume Id Perfume
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id_perfume)
    {
        $model = $this->findModel($id_perfume);
        $oldFoto = $model->foto;

        if ($this->request->isPost && $model->load($this->request->post())) {
            $image = \yii\web\UploadedFile::getInstance($model, 'foto');
            if ($image) {
                $fileName = time() . '_' . strtolower(str_replace(' ', '_', $image->baseName)) . '.' . $image->extension;
                $uploadPath = \Yii::getAlias('@webroot/uploads/');
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }
                if ($image->saveAs($uploadPath . $fileName)) {
                    $model->foto = $fileName;
                    // Delete old file if it exists
                    if ($oldFoto && file_exists($uploadPath . $oldFoto)) {
                        @unlink($uploadPath . $oldFoto);
                    }
                }
            } else {
                $model->foto = $oldFoto;
            }
            if ($model->save()) {
                return $this->redirect(['view', 'id_perfume' => $model->id_perfume]);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Perfume model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id_perfume Id Perfume
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id_perfume)
    {
        $this->findModel($id_perfume)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Perfume model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id_perfume Id Perfume
     * @return Perfume the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id_perfume)
    {
        if (($model = Perfume::findOne(['id_perfume' => $id_perfume])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
