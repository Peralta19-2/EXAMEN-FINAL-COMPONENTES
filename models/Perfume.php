<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "perfume".
 *
 * @property int $id_perfume
 * @property string $nombre_perfume
 * @property string $genero
 * @property float $precio
 * @property int $stock
 * @property int|null $id_categoria
 * @property int|null $id_marca
 *
 * @property Categoria $categoria
 * @property DetalleVenta[] $detalleVentas
 * @property Marca $marca
 */
class Perfume extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const GENERO_MASCULINO = 'Masculino';
    const GENERO_FEMENINO = 'Femenino';
    const GENERO_UNISEX = 'Unisex';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'perfume';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_categoria', 'id_marca'], 'default', 'value' => null],
            [['nombre_perfume', 'genero', 'precio', 'stock'], 'required'],
            [['genero'], 'string'],
            [['precio'], 'number'],
            [['stock', 'id_categoria', 'id_marca'], 'integer'],
            [['nombre_perfume'], 'string', 'max' => 100],
            [['foto'], 'string', 'max' => 255],
            ['genero', 'in', 'range' => array_keys(self::optsGenero())],
            [['id_categoria'], 'exist', 'skipOnError' => true, 'targetClass' => Categoria::class, 'targetAttribute' => ['id_categoria' => 'id_categoria']],
            [['id_marca'], 'exist', 'skipOnError' => true, 'targetClass' => Marca::class, 'targetAttribute' => ['id_marca' => 'id_marca']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_perfume' => 'Id Perfume',
            'nombre_perfume' => 'Nombre Perfume',
            'genero' => 'Genero',
            'precio' => 'Precio',
            'stock' => 'Stock',
            'id_categoria' => 'Id Categoria',
            'id_marca' => 'Id Marca',
            'foto' => 'Foto / Imagen',
        ];
    }

    /**
     * Gets query for [[Categoria]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategoria()
    {
        return $this->hasOne(Categoria::class, ['id_categoria' => 'id_categoria']);
    }

    /**
     * Gets query for [[DetalleVentas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDetalleVentas()
    {
        return $this->hasMany(DetalleVenta::class, ['id_perfume' => 'id_perfume']);
    }

    /**
     * Gets query for [[Marca]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMarca()
    {
        return $this->hasOne(Marca::class, ['id_marca' => 'id_marca']);
    }


    /**
     * column genero ENUM value labels
     * @return string[]
     */
    public static function optsGenero()
    {
        return [
            self::GENERO_MASCULINO => 'Masculino',
            self::GENERO_FEMENINO => 'Femenino',
            self::GENERO_UNISEX => 'Unisex',
        ];
    }

    /**
     * @return string
     */
    public function displayGenero()
    {
        return self::optsGenero()[$this->genero];
    }

    /**
     * @return bool
     */
    public function isGeneroMasculino()
    {
        return $this->genero === self::GENERO_MASCULINO;
    }

    public function setGeneroToMasculino()
    {
        $this->genero = self::GENERO_MASCULINO;
    }

    /**
     * @return bool
     */
    public function isGeneroFemenino()
    {
        return $this->genero === self::GENERO_FEMENINO;
    }

    public function setGeneroToFemenino()
    {
        $this->genero = self::GENERO_FEMENINO;
    }

    /**
     * @return bool
     */
    public function isGeneroUnisex()
    {
        return $this->genero === self::GENERO_UNISEX;
    }

    public function setGeneroToUnisex()
    {
        $this->genero = self::GENERO_UNISEX;
    }
}
