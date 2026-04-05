<?php
include 'db.php';

$sql = "SELECT * FROM subject ORDER BY id DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
?>

        <tr class="table-primary">
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['subject']; ?></td>

            <td>
                <button data-bs-target="#editSubjectModal<?php echo $row['id']; ?>" data-bs-toggle="modal"><i class="edit bi bi-pen-fill"></i></button>
                <div class="modal" id="editSubjectModal<?php echo $row['id']; ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h3 class="modal-title" style="color: #003399">Edit Subject</h3>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="subjectForm<?php echo $row['id']; ?>">
                                    <div class="mb-3">
                                        <label class="form-label">Subject Name</label>
                                        <input type="text" id="subject<?php echo $row['id']; ?>" value="<?php echo $row['subject']; ?>" class="form-control" placeholder="Enter subject name" required>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button onclick="editsubject(<?php echo $row['id']; ?>);" type="button" class="btn btn-primary">Edit subject</button>
                            </div>
                        </div>
                    </div>
                </div>
                <button onclick="deletesubject(<?php echo $row['id']; ?>);"><i class="delete bi bi-trash-fill"></i></button>
            </td>
        </tr>

<?php
    }
}
?>