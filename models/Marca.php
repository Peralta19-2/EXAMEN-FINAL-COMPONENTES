<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "marca".
 *
 * @property int $id_marca
 * @property string $nombre_marca
 * @property string|null $pais_origen
 *
 * @property Perfume[] $perfumes
 */
class Marca extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'marca';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['pais_origen'], 'default', 'value' => null],
            [['nombre_marca'], 'required'],
            [['nombre_marca', 'pais_origen'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_marca' => 'Id Marca',
            'nombre_marca' => 'Nombre Marca',
            'pais_origen' => 'Pais Origen',
        ];
    }

    /**
     * Gets query for [[Perfumes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPerfumes()
    {
        return $this->hasMany(Perfume::class, ['id_marca' => 'id_marca']);
    }

}
