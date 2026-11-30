<?php
/*
* This file is a part of graphql-youshido project.
*
* @author Alexandr Viniychuk <a@viniychuk.com>
* created: 11/30/15 12:36 AM
*/

namespace Youshido\GraphQL\Type;

class TypeMap
{
    final const string KIND_SCALAR = 'SCALAR';

    final const string KIND_OBJECT = 'OBJECT';

    final const string KIND_INTERFACE = 'INTERFACE';

    final const string KIND_UNION = 'UNION';

    final const string KIND_ENUM = 'ENUM';

    final const string KIND_INPUT_OBJECT = 'INPUT_OBJECT';

    final const string KIND_LIST = 'LIST';

    final const string KIND_NON_NULL = 'NON_NULL';

    final const string TYPE_INT = 'int';

    final const string TYPE_FLOAT = 'float';

    final const string TYPE_STRING = 'string';

    final const string TYPE_BOOLEAN = 'boolean';

    final const string TYPE_ID = 'id';

    final const string TYPE_DATETIME = 'datetime';

    final const string TYPE_DATETIMETZ = 'datetimetz';

    final const string TYPE_DATE = 'date';

    final const string TYPE_TIMESTAMP = 'timestamp';
}
