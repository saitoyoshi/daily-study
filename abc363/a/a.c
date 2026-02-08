#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int r;
  int res;
  scanf("%d",&r);
  if (r <= 99) {
	res = 100-r;
  } else if (r <= 199) {
	res = 200-r;
  } else if (r <= 299) {
	res = 300-r;
  }
  printf("%d\n",res);
  return 0;
}
