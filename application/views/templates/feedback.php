<?php
$feedback_positive = Session::get('feedback_positive');
$feedback_negative = Session::get('feedback_negative');

if (isset($feedback_positive) and is_array($feedback_positive)) {
	echo '<div class="alert alert-success">
			<ul>';
				foreach($feedback_positive as $feedback) {
					echo '<li><span> '.$feedback.' </span></li>';
				}
	echo '	</ul>
		</div>';
}


if (isset($feedback_negative) and is_array($feedback_negative)) {
	echo '<div class="alert alert-danger">
			<ul>';
				foreach($feedback_negative as $feedback) {
					echo '<li><span> '.$feedback.' </span></li>';
				}
	echo '	</ul>
		</div>';
}
