<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * A passkey already verified, waiting for the password half of the second
 * factor. Single use and short lived, like the challenge it came from.
 */
class Migration_Passkeys_second_factor extends MGR_Migration_builder
{
	protected $table_name = 'passkey_second_factor';

	public function up()
	{
		$this->dbforge->add_field([
			...$this->field_id('id'),
			...$this->field(name: 'user_id', type: MgrFieldType::Int, unsigned: true),
			...$this->field(name: 'token_hash', type: MgrFieldType::Char, constraint: 64),
			...$this->field(name: 'expires_at', type: MgrFieldType::Timestamp, nullable: false),
			...$this->field(name: 'consumed_at', type: MgrFieldType::Timestamp, nullable: true),
			...$this->field(name: 'create_date', type: MgrFieldType::Timestamp, nullable: false),
		]);

		$this->dbforge->add_key('id', true);
		$this->dbforge->create_table($this->table_name);

		$this->add_index(table: $this->table_name, columns: 'token_hash', unique: true);
		$this->add_index(table: $this->table_name, columns: 'user_id');

		$this->modify_field_timestamp(table: $this->table_name, column: 'create_date', on_update: false);
	}

	public function down()
	{
		$this->dbforge->drop_table($this->table_name);
	}
}
