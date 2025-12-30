<?php 
class Codes{
	public $db, $result;
	public function setConnect(){
		try{
			$this->db=new mysqli("localhost","root","","electronic_db");
		}catch(Exception $ex){
			die($ex->getMessage());
		}// end of catch
	}// end of setConnect method
	public function setSQL($sql) {
		try {
			$this->setConnect();
			$res = $this->db->query($sql);

	        if (!$res) {  // Check if query execution failed
	        	throw new Exception("SQL Error: " . $this->db->error);
	        }

	        if ($row = $res->fetch_array(MYSQLI_NUM)) {
	            echo $row[0]; // Only access if row exists
	        } else {
	            echo "No data returned"; // More meaningful message
	        }

	        $this->db->close();
	    } catch (Exception $ex) {
	        die("Exception: " . $ex->getMessage()); // Display exact error
	    }
	}
	public function table($sql){
		try{
			$this->setConnect();
			$this->result=$this->db->query($sql);
			$fields=$this->result->fetch_fields();
			?>
			<div class="table-responsive">
				<table id="tbl_report" class="table tables tbless table-striped table-bordered table-hover" style="width: 100%;">
					<thead class="table-info">
						<tr class="text-center">
							<?php foreach ($fields as $key => $value): ?>
								<th><?php echo $value->name; ?></th>
							<?php endforeach ?>
						</tr>
					</thead>
					<tbody>
						<?php while($row=$this->result->fetch_array(MYSQLI_NUM)){ ?>
							<tr class="text-center">
								<?php foreach ($row as $key => $value): ?>
									<td><?php echo $value; ?></td>
								<?php endforeach ?>
							</tr>
						<?php } ?>
					</tbody>
				</table>
			</div>
			<?php
			$this->db->close();
		}catch(Exception $ex){
			die($ex->getMessage());
		}// end of catch
	}// end of table method
	public function viewTable($sql,$dtTbl){
		try{
			$this->setConnect();
			$this->result=$this->db->query($sql);
			$fields=$this->result->fetch_fields();
			?>
			<div class="table-responsive">
				<table id="<?php echo $dtTbl; ?>" class="table tables tbless table-striped table-bordered table-hover" style="width: 100%;">
					<thead class="table-primary">
						<tr class="text-center">
							<?php foreach ($fields as $key => $value): ?>
								<th class="text-center"><?php echo $value->name; ?></th>
							<?php endforeach ?>
							<th class="text-center">Action</th>
						</tr>
					</thead>
					<tbody>
						<?php while($row=$this->result->fetch_array(MYSQLI_NUM)){ ?>
							<tr class="text-center">
								<?php foreach ($row as $key => $value): ?>
									<td><?php echo $value; ?></td>
								<?php endforeach ?>
								<td>
									<button type="button" title="Edit" class="btn btn-success bx bx-pencil btn-sm <?php echo "btn_edit_".str_replace("dt_","", $dtTbl); ?>" value="<?php echo $row[0]; ?>"></button>
									<button type="button" title="Remove" class="btn btn-danger bx bx-trash btn-sm <?php echo "btn_remove_".str_replace("dt_","",$dtTbl); ?>" value="<?php echo $row[0]; ?>">       </button>
								</td>
							</tr>
						<?php } ?>
					</tbody>
				</table>
			</div>
			<?php
			$this->db->close();
		}catch(Exception $ex){
			die($ex->getMessage());
		}// end of catch
	}// end of viewTable method
	public function search($sql){
		try{
			$this->setConnect();
			$res=$this->db->query($sql);
			return $res;
			$this->db->close();
		}catch(Exception $ex){
			die($ex->getMessage());
		}// end of catch
	}// end of search method
	public function fillCombo($sql, $id, $choose){
		try{
			$this->setConnect();
			$res=$this->db->query($sql);
			echo "<div class='form-group'><select id='$id' class='selects form-select' name='$id' style='width:100%'; required=''>";
			echo "<option value='' class='text-success' data-placeholder-option='true'>---$choose---</option>";
			while($row=$res->fetch_array(MYSQLI_NUM)){
				echo "<option value='$row[0]'>$row[1]</option>";
			}// end of while loop
			echo "</select></div>";
			$this->db->close();
		}catch(Exception $ex){
			die($ex->getMessage());
		}// end of catch
	}// end of fillCombo method
	public function fillComboOptions($sql, $choose){
		try{
			$this->setConnect();
			$res = $this->db->query($sql);

			echo "<option value=''>---$choose---</option>";

			while($row = $res->fetch_array(MYSQLI_NUM)){
				echo "<option value='$row[0]'>$row[1]</option>";
			}

			$this->db->close();
		}catch(Exception $ex){
			die($ex->getMessage());
		}
	}

}// end of class
?>