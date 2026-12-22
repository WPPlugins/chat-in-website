<?php
defined('ABSPATH') || exit;

/**
 * Storage for the plugin's existing custom table. Cache only for this request:
 * availability, contact details and Quick setup nonces must reflect fresh data.
 */
final class CIWS_Account_Store
{
    private $db;
    private $table;
    private $rows = array();
    private $lists = array();

    public function __construct($db, $table)
    {
        $this->db = $db;
        $this->table = $table;
    }

    private static function valid_id($id)
    {
        return (is_int($id) || is_string($id)) && (int) $id > 0 && (string) (int) $id === (string) $id;
    }

    public function get($id)
    {
        if (!self::valid_id($id)) {
            return null;
        }
        $id = (int) $id;
        if (!array_key_exists($id, $this->rows)) {
            $this->rows[$id] = $this->db->get_row(
                $this->db->prepare('SELECT * FROM %i WHERE account_id = %d', $this->table, $id)
            );
        }
        return $this->rows[$id];
    }

    /** Fetch missing team members together, then restore their selected order. */
    public function team($selection)
    {
        if (!is_scalar($selection)) {
            return array();
        }
        $ids = array();
        foreach (explode(',', (string) $selection) as $value) {
            $id = trim($value);
            if (self::valid_id($id)) {
                $ids[$id] = $id;
            }
        }
        $missing = array_values(array_diff_key($ids, $this->rows));
        if ($missing) {
            $rows = $this->db->get_results($this->db->prepare(
                'SELECT * FROM %i WHERE account_id IN (' . implode(', ', array_fill(0, count($missing), '%d')) . ')',
                array_merge(array($this->table), $missing)
            ));
            // Cache misses too. A removed account may still be referenced by other embeds.
            $this->rows += array_column((array) $rows, null, 'account_id');
            $this->rows += array_fill_keys($missing, null);
        }
        $ordered = array();
        foreach ($ids as $id) {
            if (isset($this->rows[$id])) {
                $ordered[] = $this->rows[$id];
            }
        }
        return $ordered;
    }

    /** Only account management, previews and the authorized editor need full details. */
    public function all()
    {
        if (!isset($this->lists['all'])) {
            $this->lists['all'] = (array) $this->db->get_results(
                $this->db->prepare('SELECT * FROM %i ORDER BY account_id DESC', $this->table)
            );
            $this->rows += array_column($this->lists['all'], null, 'account_id');
        }
        return $this->lists['all'];
    }

    /** Never expose serialized account settings or phone numbers in search results. */
    public function names($term = '')
    {
        $key = 'names:' . $term;
        if (!isset($this->lists[$key])) {
            $query = '' === $term
                ? $this->db->prepare('SELECT account_id, account_name FROM %i ORDER BY account_id DESC', $this->table)
                : $this->db->prepare(
                    'SELECT account_id, account_name FROM %i WHERE account_name LIKE %s ORDER BY account_id DESC',
                    $this->table,
                    '%' . $this->db->esc_like($term) . '%'
                );
            $this->lists[$key] = (array) $this->db->get_results($query);
        }
        return $this->lists[$key];
    }

    private function invalidate($id)
    {
        unset($this->rows[$id]);
        $this->lists = array();
    }

    public function create(array $fields)
    {
        if (!$this->db->insert($this->table, $fields, array('%s', '%s'))) {
            return 0;
        }
        $id = (int) $this->db->insert_id;
        $this->invalidate($id);
        return $id;
    }

    public function update($id, array $fields)
    {
        $result = $this->db->update($this->table, $fields, array('account_id' => $id), array('%s', '%s'), array('%d'));
        $this->invalidate($id);
        return $result;
    }

    public function delete($id)
    {
        $result = $this->db->delete($this->table, array('account_id' => $id), array('%d'));
        $this->invalidate($id);
        return $result;
    }
}
