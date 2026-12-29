<?php
class WP_Chatbot_QA {
    private $qa_pairs;

    public function __construct() {
        $this->qa_pairs = get_option('wp_chatbot_qa_pairs', array());
    }

    public function find_by_topic($topic) {
        $questions = array();
        if (!is_array($this->qa_pairs)) return array();

        foreach ($this->qa_pairs as $id => $pair) {
            if (isset($pair['topic']) && strtolower($pair['topic']) === strtolower($topic)) {
                $questions[] = array(
                    'id' => $id,
                    'question' => $pair['question_label']
                );
            }
        }
        return $questions;
    }

    public function find_by_keywords($query) {
        $best_topic = '';
        $best_score = 0;
        $clean_query = strtolower(trim($query, " \t\n\r\0\x0B?¿!¡.,"));

        if (!is_array($this->qa_pairs)) return null;

        foreach ($this->qa_pairs as $pair) {
            if (isset($pair['keywords'], $pair['topic'])) {
                $keywords = explode(',', strtolower($pair['keywords']));
                $current_score = 0;
                foreach ($keywords as $keyword) {
                    $trimmed = trim($keyword);
                    if (!empty($trimmed) && strpos($clean_query, $trimmed) !== false) {
                        $current_score++;
                    }
                }
                if ($current_score > $best_score) {
                    $best_score = $current_score;
                    $best_topic = $pair['topic'];
                }
            }
        }

        return ($best_score > 0) ? $best_topic : null;
    }

    public function get_answer($id) {
        return isset($this->qa_pairs[$id]['answer']) ? $this->qa_pairs[$id]['answer'] : null;
    }
}
