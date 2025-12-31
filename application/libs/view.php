<?php
class View
{
	public function render($file_name, $render_without_header_and_footer = false,$prefix='')
    {
        if ($render_without_header_and_footer) 
		{
            require_once VIEWS_PATH . $file_name . '.php';
        } else {
            require_once VIEWS_PATH . 'templates/'.$prefix.'Header.php';
            require_once VIEWS_PATH . $file_name . '.php';
            require_once VIEWS_PATH . 'templates/'.$prefix.'Footer.php';
        }
    }

    public function renderFeedbackMessages()
    {
        require_once VIEWS_PATH . 'templates/feedback.php';
        Session::delete('feedback_positive');
        Session::delete('feedback_negative');
	}
	
	private function checkForActiveController($filename, $navigation_controller)
    {
        $split_filename = explode("/", $filename);
        $active_controller = $split_filename[0];

        if ($active_controller == $navigation_controller) {
            return true;
        }
        return false;
    }

    private function checkForActiveAction($filename, $navigation_action)
    {
        $split_filename = explode("/", $filename);
        $active_action = $split_filename[1];

        if ($active_action == $navigation_action) {
            return true;
        }
        return false;
    }
    private function checkForActiveControllerAndAction($filename, $navigation_controller_and_action)
    {
        $split_filename = explode("/", $filename);
        if(isset($split_filename[0]))$active_controller = $split_filename[0];
        if(isset($split_filename[1]))$active_action = $split_filename[1];

        $split_filename = explode("/", $navigation_controller_and_action);
        $navigation_controller = $split_filename[0];
        $navigation_action = $split_filename[1];

        if ($active_controller == $navigation_controller AND $active_action == $navigation_action) {
            return true;
        }
        return false;
    }
}
