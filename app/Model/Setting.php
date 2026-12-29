<?php
App::uses('AppModel','Model');
class Setting extends AppModel
{
    public $name = 'Setting';
    public $useTable = 'setting';
    public $primaryKey = 'id';

    var $validate = array();

    /*
    Login Validation Function
    */

    public function afterSave($created, $option = array())
    {
        $configData = $this->find('all', array(
            'contain' => array(),
            'conditions' => array('code' => 'config')
        ));

        $configData = Set::extract('/Setting/.', $configData);

        $tempArr = array();

        foreach($configData as $key => $val)
        {
            $tempArr[$val['config_key']] = $val['config_value'];
        }

        Cache::delete('config_data');
        Cache::write('config_data', $tempArr);
        Cache::delete('configarray_data');
        Cache::delete('configarray_email');

    }

    function Validation()
    {
        $validate1 = array(
            
             'config_company_email' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true),
                'mustBeEmail' => array(
                    'rule' => "/^([a-zA-Z0-9_.-])+@(([a-zA-Z0-9-])+.)+([a-zA-Z0-9]{2,4})+$/",
                    'message' => 'Please enter valid email address',
                    'last' => true),
            ),
              /*'config_company_contact_no' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true),
                 'config_company_contact_no-3' => array(
                    'last'       => true,
                    'rule' => array('between', 10, 10),
                    'message'    => 'Mobile Number must be 10 digit'
                )
            ),*/
            'config_max_upload_file_size' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_country_id' => array(
                'mustnotBlank' => array(
                    'rule' => array('comparison', '!=', 0),
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_state_id' => array(
                'mustnotBlank' => array(
                    'rule' => array('comparison', '!=', 0),
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_currency_code' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_currency_symbol' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_default_item_list_per_page_catalog' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_default_item_list_per_page_admin' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_invoice_prefix' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_display_stock' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_cat_img_size_height' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_cat_img_size_width' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_cat_thumb_img_size_height' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_cat_thumb_img_size_width' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_cat_list_img_size_height' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_cat_list_img_size_width' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_product_img_size_height' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_product_img_size_width' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_product_thumb_img_size_height' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_product_thumb_img_size_width' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_product_list_img_size_height' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_product_list_img_size_width' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_corporate_email' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_prod_enq_email' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_business_email' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_prod_register_email' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_customer_complaint_email' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            ),
            'config_career_email' => array(
                'mustnotBlank' => array(
                    'rule' => 'notBlank',
                    'message' => 'This field is required',
                    'last' => true)
            )
        );
        $this->validate = $validate1;
        return $this->validates();
    }
}