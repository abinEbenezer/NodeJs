<table class=" table table-secondary p-t-0">
     <thead>
         <tr>
             <th>Date</th>
             <th>Action</th>
             <th>Remarks</th>
             <th>Attempt #</th>
             <th>By</th>
         </tr>
     </thead>
     <tbody>
         <?php
         if (!empty($history)) {
             foreach ($history as $his) {
                 ?>
                 <tr>
                     <td><?= date('Y-m-d H:i', $his->created); ?></td>
                     <td>
                         <?php
                         switch (strtolower($his->action)) {
                             case 'ndr':
                                 echo 'NDR Raised';
                                 break;
                             case 're-attempt':
                                 echo 'Re-attempt';
                                 break;
                             default:
                                 echo strtoupper($his->action);
                         }
                         ?>
                     </td>
                     <td><?= $his->remarks; ?></td>
                     <td><?= $his->attempt; ?></td>
                     <td><?= $his->source; ?></td>
                 </tr>
                 <?php
             }
         }
         ?>
     </tbody>
 </table>