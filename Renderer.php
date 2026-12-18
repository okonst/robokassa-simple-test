<?php

/**
 * View-specific wrapper.
 * Limits the accessible scope available to templates.
 */

class Renderer{
    /**
     * Template being rendered.
     */
    protected $template = null;

    private $params = [];


    /**
     * Initialize a new view context.
     */
    public function __construct($template) {
        $this->template = $template;
    }

    /**
     * Safely escape/encode the provided data.
     */
    public function h($data) {
        return htmlspecialchars((string) $data, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Render the template, returning it's content.
     * @param array $data Data made available to the view.
     * @return string The rendered template.
     */
    public function render(Array $data) {
        $this->params = (array) $data;

        ob_start();
        include __DIR__ . DIRECTORY_SEPARATOR . $this->template;
        $content = ob_get_contents();
        ob_end_clean();
        return $content;
    }

    /**
     * Check if param set
     */
    public function has($name='')
    {
        return isset($this->params[$name]);
    }

    /**
     * Getter for variables in template
     */
    public function __get($name = '')
    {
        if(isset($this->params[$name])) return $this->params[$name];

        return $this->{$name};
    }
}
	


?>
