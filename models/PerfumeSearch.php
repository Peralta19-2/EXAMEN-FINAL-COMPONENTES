<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Perfume;

/**
 * PerfumeSearch represents the model behind the search form of `app\models\Perfume`.
 */
class PerfumeSearch extends Perfume
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_perfume', 'stock', 'id_categoria', 'id_marca'], 'integer'],
            [['nombre_perfume', 'genero'], 'safe'],
            [['precio'], 'number'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     * @param string|null $formName Form name to be used into `->load()` method.
     *
     * @return ActiveDataProvider
     */
    public function search($params, $formName = null)
    {
        $query = Perfume::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id_perfume' => $this->id_perfume,
            'precio' => $this->precio,
            'stock' => $this->stock,
            'id_categoria' => $this->id_categoria,
            'id_marca' => $this->id_marca,
        ]);

        $query->andFilterWhere(['like', 'nombre_perfume', $this->nombre_perfume])
            ->andFilterWhere(['like', 'genero', $this->genero]);

        return $dataProvider;
    }
}
