<?php
// initialisation
global $mf_domain;


// class with static properties encapsulating functions for the field type

class audio_field extends mf_custom_fields {

  public $allow_multiple = TRUE;
  public $has_properties = FALSE;

  function get_properties() {
    return  array(
      'js'  => TRUE,
      'js_dependencies' => array(), 
      'css' => FALSE
    );
  }

  public function _update_description(){
    global $mf_domain;
    $this->description = __("Audio upload with player",$mf_domain);
  }

  public function display_field( $field, $group_index = 1, $field_index = 1){
    global $mf_domain;
    
    $field_style = '';
    $imageThumbID = "img_thumb_".$field['input_id']; 
    if(!$field['input_value']){
      $value = '';
      $field_style = 'style="display:none;"';
    }else{
      $audio = sprintf("%s%s",MF_FILES_URL,$field['input_value']);
      $value = $value = stripslashes(trim($audio.'<audio src="'.$audio.'" controls>'.$audio.'</audio>'));
    }

    $out  = '<div class="image_layout">';
    $out .= sprintf('<div class="audio_player image_photo"><div id="obj-%s" class="audio_wrap" style="height: 110px;">',$field['input_id']);
    $out .= $value;
    $out .= '</div>';
    $out .= sprintf('<div id="photo_edit_link_%s"  %s class="photo_edit_link">',$field['input_id'],$field_style);
    $out .= sprintf('<a href="%s" target="_blank" id="edit-%s" >%s</a> | ',MF_FILES_URL.$field['input_value'],$field['input_id'],__('Download',$mf_domain));
    $out .= sprintf('<a href="#remove" class="remove remove_audio" alt="%s" id="remove-%s" >%s</a>',__('Are you sure?', $mf_domain),$field['input_id'],__('Delete',$mf_domain));
    $out .= '</div>';
    $out .='</div>';
    $out .= '<div class="image_input audio_frame">';
    $out .= '<div class="mf_custom_field">';
    $out .= sprintf('<div id="response-%s" style="display:none;" ></div>',$field['input_id']);
    $out .= sprintf('<input type="hidden" id="%s" name="%s" value="%s" %s >',$field['input_id'],$field['input_name'],$field['input_value'],$field['input_validate']);
    $out .= $this->upload($field['input_id'],'audio','mf_audio_callback_upload');
    $out .= '</div></div>';
    $out .= '</div>';
    return $out;
  }
  
}
