<?php

return [
    /*
     * The class name of the data model that holds additional data.
     *
     * The model must be or extend `Centrex\ModelData\Models\Data`.
     */
    'data_model' => Centrex\ModelData\Models\Data::class,

    /*
     * The name of the column which holds the ID of the model related to the data.
     *
     * You can change this value if you have set a different name in the migration for the model_datas table.
     */
    'model_primary_key_attribute' => 'model_id',
];
