<?php
/**
 * Date: 3/24/17
 *
 * @author Volodymyr Rashchepkin <rashepkin@gmail.com>
 */

namespace Youshido\GraphQL\Directive;

class DirectiveLocation
{

    final const string QUERY = 'QUERY';

    final const string MUTATION = 'MUTATION';

    final const string FIELD = 'FIELD';

    final const string FIELD_DEFINITION = 'FIELD_DEFINITION';

    final const string FRAGMENT_DEFINITION = 'FRAGMENT_DEFINITION';

    final const string FRAGMENT_SPREAD = 'FRAGMENT_SPREAD';

    final const string INLINE_FRAGMENT = 'INLINE_FRAGMENT';

    final const string ENUM_VALUE = 'ENUM_VALUE';
}
