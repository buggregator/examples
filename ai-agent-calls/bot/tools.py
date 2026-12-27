import json

ORDERS = {'NW-20418': {'id': 'NW-20418', 'customer': 'Anna',
                       'total': '84.50 EUR', 'status': 'payment_failed'}}
CHARGES = {'NW-20418': [{'id': 'ch_7731a', 'amount': '84.50 EUR',
                         'status': 'captured'}]}

NUMBER = {'type': 'string', 'description': 'Order number, for example NW-20418'}


def tool(name, description, argument):
    return {'type': 'function', 'function': {
        'name': name,
        'description': description,
        'parameters': {'type': 'object', 'properties': {argument: NUMBER},
                       'required': [argument]},
    }}


# What the model reads about the tools, in every call.
TOOLS = [
    tool('get_order',
         'Look up an order by its number. Returns the customer, the total and '
         'the payment status, as the shop knows it. '
         'Use it first, before you answer a question about an order.', 'id'),
    tool('get_charges',
         'List what the payment provider charged for an order. '
         'Returns the amount and the status of every charge. '
         'Use it when a customer says the payment status is wrong.', 'order'),
]


def run(function):
    arguments = json.loads(function.arguments)
    if function.name == 'get_order':
        return json.dumps(ORDERS.get(arguments['id'], {'error': 'no such order'}))
    return json.dumps(CHARGES.get(arguments['order'], []))
