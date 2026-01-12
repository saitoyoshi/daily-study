#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int a,b;
  scanf("%d %d", &a,&b);
  int div = a / b;
  int mod = a % b;
  if (mod == 0) {
	printf("%d\n", div);
  } else {
	int t;
	if (mod > 0.5 * b) {
		t = (div+1);
	} else {
		t = (div);
	}
	printf("%d\n", t);
  }
  return 0;
}
