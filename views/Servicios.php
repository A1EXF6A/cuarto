    <h2>Gestion de Estudiantes</h2>
    <p>Click en los botones de la barra de herramientas del datagrid para realizar acciones CRUD.</p>

        <table id="dg" title="Mis Estudiantes" class="easyui-datagrid" style="width:700px;height:250px"
            url="/visual/cuarto/models/getData.php"
            toolbar="#toolbar" pagination="true"
            rownumbers="true" fitColumns="true" singleSelect="true">
        <thead>
            <tr>
                <th field="est_cedula" width="50">CEDULA</th>
                <th field="est_nombre" width="50">NOMBRE</th>
                <th field="est_apellido" width="50">APELLIDO</th>
                <th field="est_direccion" width="50">DIRECCION</th>
                <th field="est_telefono" width="50">TELEFONO</th>
                <th field="est_genero" width="50">GENERO</th>
            
            </tr>
        </thead>
    </table>
    <div id="toolbar">
        <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-add" plain="true" onclick="newUser()">Crear</a>
        <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-edit" plain="true" onclick="editUser()">Editar</a>
        <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-remove" plain="true" onclick="destroyUser()">Eliminar</a>
        <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-search" plain="true" onclick="searchStudent()">Buscar Estudiante</a>
        <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-reload" plain="true" onclick="showAllStudents()">Mostrar Todos</a>
    </div>
    
    <div id="dlg" class="easyui-dialog" style="width:400px" data-options="closed:true,modal:true,border:'thin',buttons:'#dlg-buttons'">
        <form id="fm" method="post" novalidate style="margin:0;padding:20px 50px">
            <h3>User Information</h3>
            <div style="margin-bottom:10px">
                <input name="est_cedula" class="easyui-textbox" required="true" label="CEDULA:" style="width:100%">
            </div>
            <div style="margin-bottom:10px">
                <input name="est_nombre" class="easyui-textbox" required="true" label="NOMBRE:" style="width:100%">
            </div>
            <div style="margin-bottom:10px">
                <input name="est_apellido" class="easyui-textbox" required="true" label="APELLIDO:" style="width:100%">
            </div>
            <div style="margin-bottom:10px">
                <input name="est_direccion" class="easyui-textbox" required="true" label="DIRECCION:" style="width:100%">
            </div>
            <div style="margin-bottom:10px">
                <input name="est_telefono" class="easyui-textbox" required="true" label="TELEFONO:" style="width:100%">
            </div>
            <div style="margin-bottom:10px">
                <input name="est_genero" class="easyui-textbox" required="true" label="GENERO:" style="width:100%">
            </div>
        </form>
    </div>
    <div id="dlg-buttons">
        <a href="javascript:void(0)" class="easyui-linkbutton c6" iconCls="icon-ok" onclick="saveUser()" style="width:90px">Save</a>
        <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-cancel" onclick="javascript:$('#dlg').dialog('close')" style="width:90px">Cancel</a>
    </div>
    <script type="text/javascript">
        var url;
        function newUser(){
            $('#dlg').dialog('open').dialog('center').dialog('setTitle','New User');
            $('#fm').form('clear');
            url = '';
        }
        function editUser(){
            var row = $('#dg').datagrid('getSelected');
            if (row){
                $('#dlg').dialog('open').dialog('center').dialog('setTitle','Edit User');
                $('#fm').form('load',row);
                url = '/visual/cuarto/models/updateUser.php';
            }
        }
        function saveUser(){
            $('#fm').form('submit',{
                url: url ? url : "/visual/cuarto/models/createUser.php",
                iframe: false,
                onSubmit: function(){
                    return $(this).form('validate');
                },
                success: function(result){
                    var result = eval('('+result+')');
                    if (result.errorMsg){
                        $.messager.show({
                            title: 'Error',
                            msg: result.errorMsg
                        });
                    } else {
                        $('#dlg').dialog('close');    
                        $('#dg').datagrid('reload');   
                        url = ''; 
                    }
                }
            });
        }
        function destroyUser(){
            var row = $('#dg').datagrid('getSelected');
            if (row){
                $.messager.confirm('Confirm','Are you sure you want to destroy this user?',function(r){
                    if (r){
                        $.get('/visual/cuarto/models/removeUser.php', 
                        { est_cedula: row.est_cedula },
                        function(result){
                            if (result.success){
                                $('#dg').datagrid('reload');
                            } else {
                                $.messager.show({
                                    title: 'Error',
                                    msg: result.errorMsg
                                });
                            }
                        },
                        'json'
                    );

                    }
                });
            }
        }
        function searchStudent(){
            var ced = prompt('Ingrese la cédula del estudiante:');
            if (ced === null) return; 
            ced = ced.trim();
            if (!ced){
                $.messager.alert('Aviso','Debe ingresar una cédula.','info');
                return;
            }
            $.getJSON('/visual/cuarto/models/student.php', { est_cedula: ced }, function(result){
                if (!result){
                    $.messager.show({ title: 'Error', msg: 'Respuesta vacía del servidor' });
                    return;
                }
                if (result.errorMsg){
                    $.messager.show({ title: 'Error', msg: result.errorMsg });
                    return;
                }
                var rows = [];
                if (Array.isArray(result)){
                    rows = result;
                } else if (result.rows && Array.isArray(result.rows)){
                    rows = result.rows;
                } else if (result.est_cedula || result.est_nombre || result.est_apellido){
                    rows = [result];
                } else if (result.success && result.data){
                    if (Array.isArray(result.data)) rows = result.data; else rows = [result.data];
                }
                if (rows.length === 0){
                    $.messager.alert('No encontrado','No se encontró el estudiante con cédula: '+ced,'info');
                } else {
                    $('#dg').datagrid('loadData', { total: rows.length, rows: rows });
                }
            }).fail(function(jqxhr, textStatus, error){
                    window.alert('No existe un estudiante con esa cédula.');
            });
        }
            function showAllStudents(){
                var dg = $('#dg');
                var opts = dg.datagrid('options');
                opts.url = '/visual/cuarto/models/getData.php';
                dg.datagrid('reload');
            }
    </script>